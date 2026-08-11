<?php
// app/Http/Controllers/Api/BiometricSyncController.php

namespace app\Http\Controllerspp\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\BiometricDevice;
use App\Models\AttendanceSyncLog;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BiometricSyncController extends Controller
{
    /**
     * Receive attendance logs from agent.
     */
    public function sync(Request $request)
    {
        // Validate API key and get device with account
        $device = $this->validateApiKey($request);
        if (!$device) {
            return response()->json(['error' => 'Invalid API Key'], 401);
        }

        $request->validate([
            'sync_id' => 'required|string',
            'logs' => 'required|array',
            'logs.*.biometric_id' => 'required|string',
            'logs.*.timestamp' => 'required|date_format:Y-m-d H:i:s',
            'logs.*.type' => 'required|in:check_in,check_out'
        ]);

        // Create sync log scoped to account
        $syncLog = AttendanceSyncLog::create([
            'account_id' => $device->account_id,
            'device_id' => $device->id,
            'sync_date' => now(),
            'sync_start' => now(),
            'total_records' => count($request->logs),
            'status' => 'running'
        ]);

        $newRecords = 0;
        $duplicateRecords = 0;
        $failedRecords = 0;
        $errors = [];

        DB::beginTransaction();

        try {
            foreach ($request->logs as $log) {
                // Find employee by biometric_id within the account
                $employee = Employee::where('account_id', $device->account_id)
                    ->where('biometric_id', $log['biometric_id'])
                    ->first();

                if (!$employee) {
                    $failedRecords++;
                    $errors[] = "Employee not found for biometric_id: {$log['biometric_id']}";
                    continue;
                }

                $date = Carbon::parse($log['timestamp'])->toDateString();
                $time = Carbon::parse($log['timestamp'])->format('H:i:s');

                // Check for duplicate within 5 minutes window
                $existing = Attendance::where('account_id', $device->account_id)
                    ->where('employee_id', $employee->id)
                    ->where('date', $date)
                    ->when($log['type'] === 'check_in', function($q) use ($time) {
                        return $q->whereRaw("ABS(TIMESTAMPDIFF(MINUTE, check_in, ?)) < 5", [$time]);
                    })
                    ->when($log['type'] === 'check_out', function($q) use ($time) {
                        return $q->whereRaw("ABS(TIMESTAMPDIFF(MINUTE, check_out, ?)) < 5", [$time]);
                    })
                    ->first();

                if ($existing) {
                    $duplicateRecords++;
                    continue;
                }

                // Process check_in or check_out
                if ($log['type'] === 'check_in') {
                    $attendance = Attendance::firstOrCreate(
                        [
                            'account_id' => $device->account_id,
                            'employee_id' => $employee->id,
                            'date' => $date
                        ],
                        [
                            'uuid' => (string) Str::uuid(),
                            'source' => 'biometric',
                            'raw_data' => json_encode($log),
                            'status' => 'present'
                        ]
                    );
                    $attendance->check_in = $time;
                    $attendance->save();

                } elseif ($log['type'] === 'check_out') {
                    $attendance = Attendance::where('account_id', $device->account_id)
                        ->where('employee_id', $employee->id)
                        ->where('date', $date)
                        ->first();

                    if ($attendance) {
                        $attendance->check_out = $time;
                        $attendance->source = 'biometric';
                        $rawData = $attendance->raw_data ? json_decode($attendance->raw_data, true) : [];
                        $rawData[] = $log;
                        $attendance->raw_data = json_encode($rawData);
                        $attendance->save();

                        // Calculate total hours
                        if ($attendance->check_in && $attendance->check_out) {
                            $attendance->calculateHours();
                            $attendance->save();
                        }
                    }
                }

                $newRecords++;
            }

            // Update sync log
            $syncLog->update([
                'sync_end' => now(),
                'new_records' => $newRecords,
                'duplicate_records' => $duplicateRecords,
                'failed_records' => $failedRecords,
                'status' => $failedRecords > 0 ? 'completed_with_errors' : 'completed'
            ]);

            // Update device last sync
            $device->update(['last_sync_at' => now()]);

            DB::commit();

            return response()->json([
                'success' => true,
                'sync_id' => $request->sync_id,
                'processed' => $newRecords,
                'duplicates' => $duplicateRecords,
                'failed' => $failedRecords,
                'errors' => $errors,
                'message' => 'Sync completed successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            $syncLog->update([
                'sync_end' => now(),
                'status' => 'failed',
                'error_message' => \App\Support\UserError::message($e)
            ]);

            return response()->json([
                'success' => false,
                'error' => \App\Support\UserError::message($e, 'synchronize attendance')
            ], 500);
        }
    }

    /**
     * Get sync status for a specific sync.
     */
    public function syncStatus(Request $request)
    {
        $device = $this->validateApiKey($request);
        if (!$device) {
            return response()->json(['error' => 'Invalid API Key'], 401);
        }

        $request->validate([
            'sync_id' => 'required|string'
        ]);

        $syncLog = AttendanceSyncLog::where('account_id', $device->account_id)
            ->where('device_id', $device->id)
            ->where('id', $request->sync_id)
            ->first();

        if (!$syncLog) {
            return response()->json([
                'success' => false,
                'message' => 'Sync log not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'sync' => [
                'id' => $syncLog->id,
                'total_records' => $syncLog->total_records,
                'new_records' => $syncLog->new_records,
                'duplicate_records' => $syncLog->duplicate_records,
                'failed_records' => $syncLog->failed_records,
                'status' => $syncLog->status,
                'error_message' => $syncLog->error_message,
                'created_at' => $syncLog->created_at,
                'completed_at' => $syncLog->sync_end
            ]
        ]);
    }

    /**
     * Validate API key and return device with account.
     */
    private function validateApiKey($request)
    {
        $apiKey = $request->header('X-API-Key');
        if (!$apiKey) {
            return null;
        }

        return BiometricDevice::where('api_key', $apiKey)
            ->where('is_active', true)
            ->first();
    }
}
