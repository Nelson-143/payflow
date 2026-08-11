<?php
// app/Http/Controllers/BiometricDeviceController.php

namespace App\Http\Controllers;

use App\Models\BiometricDevice;
use App\Models\Employee;
use App\Models\AttendanceSyncLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class BiometricDeviceController extends Controller
{
    /**
     * Display list of biometric devices.
     */
    public function index()
    {
        $accountId = auth()->user()->account_id;

        $devices = BiometricDevice::where('account_id', $accountId)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('biometric-devices.index', compact('devices'));
    }

    /**
     * Show form to create a new device.
     */
    public function create()
    {
        return view('biometric-devices.create');
    }

    /**
     * Store a new biometric device.
     */
    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'device_name' => 'required|string|max:255',
            'device_type' => 'required|in:zkteco,biotime,other',
            'ip_address' => 'required|ip',
            'port' => 'required|integer|min:1|max:65535',
            'db_type' => 'required|in:postgresql,mysql',
            'db_host' => 'required|string',
            'db_port' => 'required|integer',
            'db_name' => 'required|string',
            'db_user' => 'required|string',
            'db_password' => 'required|string',
            'db_table_prefix' => 'nullable|string',
            'serial_number' => 'nullable|string|max:100',
            'sync_frequency' => 'required|in:realtime,hourly,daily,manual'
        ]);

        // Check if device already exists with same IP
        $existing = BiometricDevice::where('account_id', $accountId)
            ->where('ip_address', $request->ip_address)
            ->where('is_active', true)
            ->first();

        if ($existing) {
            return redirect()
                ->back()
                ->with('error', 'Device already registered with this IP address')
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Encrypt the password before storing
            $encryptedPassword = Crypt::encryptString($request->db_password);

            // Generate API key for the agent
            $apiKey = Str::random(40);

            $device = BiometricDevice::create([
                'uuid' => Str::uuid(),
                'account_id' => $accountId,
                'device_name' => $request->device_name,
                'device_type' => $request->device_type,
                'ip_address' => $request->ip_address,
                'port' => $request->port,
                'db_type' => $request->db_type,
                'db_host' => $request->db_host,
                'db_port' => $request->db_port,
                'db_name' => $request->db_name,
                'db_user' => $request->db_user,
                'db_password' => $encryptedPassword,
                'db_table_prefix' => $request->db_table_prefix,
                'serial_number' => $request->serial_number,
                'sync_frequency' => $request->sync_frequency,
                'api_key' => $apiKey,
                'is_active' => true
            ]);

            DB::commit();

            return redirect()
                ->route('biometric-devices.show', $device->uuid)
                ->with('success', 'Biometric device added successfully!');

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();

            // Handle specific database errors
            if (str_contains($e->getMessage(), 'Data too long for column')) {
                return redirect()
                    ->back()
                    ->with('error', 'Database password is too long. Please use a shorter password or contact support.')
                    ->withInput();
            }

            Log::error('Failed to create biometric device', ['error' => $e->getMessage()]);

            return redirect()
                ->back()
                ->with('error', 'Error adding device. Please check the logs or contact support.')
                ->withInput();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create biometric device', ['error' => $e->getMessage()]);

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e))
                ->withInput();
        }
    }

    /**
     * Show device details with API info.
     */
    public function show($uuid)
    {
        $accountId = auth()->user()->account_id;

        $device = BiometricDevice::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        // Get sync logs for this device
        $syncLogs = AttendanceSyncLog::where('account_id', $accountId)
            ->where('device_id', $device->id)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        // Get employees with their biometric mapping
        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->orderBy('employee_code')
            ->get(['id', 'employee_code', 'first_name', 'last_name', 'biometric_id']);

        return view('biometric-devices.show', compact('device', 'syncLogs', 'employees'));
    }

    /**
     * Show form to edit device.
     */
    public function edit($uuid)
    {
        $accountId = auth()->user()->account_id;

        $device = BiometricDevice::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('biometric-devices.edit', compact('device'));
    }

    /**
     * Update device.
     */
    public function update(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $device = BiometricDevice::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $request->validate([
            'device_name' => 'required|string|max:255',
            'device_type' => 'required|in:zkteco,biotime,other',
            'ip_address' => 'required|ip',
            'port' => 'required|integer|min:1|max:65535',
            'db_type' => 'required|in:postgresql,mysql',
            'db_host' => 'required|string',
            'db_port' => 'required|integer',
            'db_name' => 'required|string',
            'db_user' => 'required|string',
            'db_password' => 'nullable|string',
            'db_table_prefix' => 'nullable|string',
            'serial_number' => 'nullable|string|max:100',
            'sync_frequency' => 'required|in:realtime,hourly,daily,manual'
        ]);

        // Check if another device has same IP
        $existing = BiometricDevice::where('account_id', $accountId)
            ->where('ip_address', $request->ip_address)
            ->where('id', '!=', $device->id)
            ->where('is_active', true)
            ->first();

        if ($existing) {
            return redirect()
                ->back()
                ->with('error', 'Another device already registered with this IP address')
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $updateData = [
                'device_name' => $request->device_name,
                'device_type' => $request->device_type,
                'ip_address' => $request->ip_address,
                'port' => $request->port,
                'db_type' => $request->db_type,
                'db_host' => $request->db_host,
                'db_port' => $request->db_port,
                'db_name' => $request->db_name,
                'db_user' => $request->db_user,
                'db_table_prefix' => $request->db_table_prefix,
                'serial_number' => $request->serial_number,
                'sync_frequency' => $request->sync_frequency
            ];

            if ($request->filled('db_password')) {
                $updateData['db_password'] = Crypt::encryptString($request->db_password);
            }

            $device->update($updateData);

            DB::commit();

            return redirect()
                ->route('biometric-devices.show', $device->uuid)
                ->with('success', 'Device updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update biometric device', ['error' => $e->getMessage()]);

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e))
                ->withInput();
        }
    }

    /**
     * Regenerate API key for device.
     */
    public function regenerateApiKey($uuid)
    {
        $accountId = auth()->user()->account_id;

        $device = BiometricDevice::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        DB::beginTransaction();

        try {
            $newApiKey = Str::random(40);
            $device->update(['api_key' => $newApiKey]);

            DB::commit();

            return response()->json([
                'success' => true,
                'api_key' => $newApiKey,
                'message' => 'API Key regenerated successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => \App\Support\UserError::message($e)
            ], 500);
        }
    }

    /**
     * Toggle device status (active/inactive).
     */
    public function toggleStatus($uuid)
    {
        $accountId = auth()->user()->account_id;

        $device = BiometricDevice::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        DB::beginTransaction();

        try {
            $device->update(['is_active' => !$device->is_active]);

            DB::commit();

            return response()->json([
                'success' => true,
                'is_active' => $device->is_active,
                'message' => $device->is_active ? 'Device activated' : 'Device deactivated'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => \App\Support\UserError::message($e)
            ], 500);
        }
    }

    /**
     * Delete device.
     */
    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;

        $device = BiometricDevice::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        // Check if device has any sync logs
        if (AttendanceSyncLog::where('device_id', $device->id)->count() > 0) {
            return redirect()
                ->back()
                ->with('error', 'Cannot delete device with sync logs. Deactivate it instead.');
        }

        DB::beginTransaction();

        try {
            $device->delete();

            DB::commit();

            return redirect()
                ->route('biometric-devices.index')
                ->with('success', 'Device deleted successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Test device connection.
     */
    public function testConnection($uuid)
    {
        $accountId = auth()->user()->account_id;

        $device = BiometricDevice::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        try {
            // Decrypt the password
            $password = Crypt::decryptString($device->db_password);

            if ($device->db_type === 'postgresql') {
                $pdo = new \PDO(
                    "pgsql:host={$device->db_host};port={$device->db_port};dbname={$device->db_name}",
                    $device->db_user,
                    $password
                );
            } else {
                $pdo = new \PDO(
                    "mysql:host={$device->db_host};port={$device->db_port};dbname={$device->db_name}",
                    $device->db_user,
                    $password
                );
            }

            $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            $pdo->query('SELECT 1');

            return response()->json([
                'success' => true,
                'message' => 'Database connection successful!'
            ]);

        } catch (\Exception $e) {
            Log::error('Device connection test failed', [
                'device_id' => $device->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => \App\Support\UserError::message($e)
            ], 500);
        }
    }

    /**
     * Download agent configuration file.
     */
    public function downloadAgentConfig($uuid)
    {
        $accountId = auth()->user()->account_id;

        $device = BiometricDevice::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $configContent = "# PayFlow Attendance Agent Configuration
# Generated for device: {$device->device_name}
# Date: " . now()->format('Y-m-d H:i:s') . "

# Device Configuration
DEVICE_NAME={$device->device_name}
DEVICE_IP={$device->ip_address}
DEVICE_PORT={$device->port}

# Database Configuration (ZKTeco Database)
DB_TYPE={$device->db_type}
DB_HOST={$device->db_host}
DB_PORT={$device->db_port}
DB_NAME={$device->db_name}
DB_USER={$device->db_user}
DB_PASSWORD=ENTER_ON_AGENT_COMPUTER
DB_TABLE_PREFIX={$device->db_table_prefix}

# Cloud API Configuration
API_URL=" . url('/api/biometric') . "
API_KEY={$device->api_key}

# Sync Configuration
SYNC_INTERVAL=5
SYNC_LAST_DAYS=1
LOG_LEVEL=info";

        return response($configContent)
            ->header('Content-Type', 'text/plain')
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('Content-Disposition', 'attachment; filename="payflow-agent-config.txt"');
    }

    public function getSyncLogs($uuid)
    {
        $accountId = auth()->user()->account_id;

        $device = BiometricDevice::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $logs = AttendanceSyncLog::with('employee')
            ->where('account_id', $accountId)
            ->where('device_id', $device->id)
            ->latest()
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'logs' => $logs,
        ]);
    }

    public function getSyncLogsForAgent(Request $request, $uuid)
    {
        $apiKey = $request->header('X-API-Key');
        if (!$apiKey) {
            return response()->json(['success' => false, 'error' => 'API key required'], 401);
        }

        $device = BiometricDevice::where('api_key', $apiKey)
            ->where('uuid', $uuid)
            ->where('is_active', true)
            ->first();

        if (!$device) {
            return response()->json(['success' => false, 'error' => 'Invalid API key'], 401);
        }

        $logs = AttendanceSyncLog::with('employee')
            ->where('account_id', $device->account_id)
            ->where('device_id', $device->id)
            ->latest()
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'logs' => $logs,
        ]);
    }

    public function updateEmployeeMappingForAdmin(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        BiometricDevice::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                Rule::exists('employees', 'id')->where('account_id', $accountId),
            ],
            'biometric_id' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('employees', 'biometric_id')
                    ->where('account_id', $accountId)
                    ->ignore($request->employee_id),
            ],
        ]);

        $employee = Employee::where('account_id', $accountId)
            ->where('id', $validated['employee_id'])
            ->firstOrFail();

        $employee->update([
            'biometric_id' => $validated['biometric_id'] ?: null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Employee mapping updated successfully',
        ]);
    }

    // ==========================================
    // API ENDPOINTS FOR AGENT
    // ==========================================

    /**
     * API Endpoint: Receive attendance sync from agent
     */
    public function syncAttendance(Request $request)
    {
        try {
            // Verify API key
            $apiKey = $request->header('X-API-Key');
            if (!$apiKey) {
                return response()->json(['success' => false, 'error' => 'API key required'], 401);
            }

            $device = BiometricDevice::where('api_key', $apiKey)
                ->where('is_active', true)
                ->first();

            if (!$device) {
                return response()->json(['success' => false, 'error' => 'Invalid API key'], 401);
            }

            // Validate request
            $request->validate([
                'sync_id' => 'required|string',
                'device_name' => 'required|string',
                'records' => 'required|array',
                'records.*.employee_code' => 'required|string',
                'records.*.employee_name' => 'required|string',
                'records.*.check_in' => 'required|date',
                'records.*.check_out' => 'required|date',
                'records.*.biometric_id' => 'nullable|string'
            ]);

            $syncId = $request->sync_id;
            $records = $request->records;

            $processed = 0;
            $duplicates = 0;
            $failed = 0;
            $errors = [];

            DB::beginTransaction();

            foreach ($records as $record) {
                try {
                    // Find employee by employee_code
                    $employee = Employee::where('account_id', $device->account_id)
                        ->where('employee_code', $record['employee_code'])
                        ->first();

                    if (!$employee) {
                        $failed++;
                        $errors[] = "Employee not found: {$record['employee_code']}";
                        continue;
                    }

                    // Update biometric_id if provided and different
                    if (!empty($record['biometric_id']) && $employee->biometric_id !== $record['biometric_id']) {
                        $employee->update(['biometric_id' => $record['biometric_id']]);
                    }

                    // Check if attendance already exists (prevent duplicates)
                    $exists = AttendanceSyncLog::where('account_id', $device->account_id)
                        ->where('device_id', $device->id)
                        ->where('employee_id', $employee->id)
                        ->whereDate('sync_date', date('Y-m-d', strtotime($record['check_in'])))
                        ->exists();

                    if ($exists) {
                        $duplicates++;
                        continue;
                    }

                    // Create attendance record
                    AttendanceSyncLog::create([
                        'account_id' => $device->account_id,
                        'device_id' => $device->id,
                        'employee_id' => $employee->id,
                        'sync_date' => date('Y-m-d', strtotime($record['check_in'])),
                        'sync_start' => $record['check_in'],
                        'sync_end' => $record['check_out'],
                        'raw_data' => json_encode($record),
                        'status' => 'completed'
                    ]);

                    $processed++;

                } catch (\Exception $e) {
                    $failed++;
                    $errors[] = 'One attendance record could not be processed. Check its employee code and timestamps.';
                    Log::error('Failed to process attendance record', [
                        'record' => $record,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            DB::commit();

            // Update device last sync time
            $device->update(['last_sync_at' => now()]);

            return response()->json([
                'success' => true,
                'sync_id' => $syncId,
                'processed' => $processed,
                'duplicates' => $duplicates,
                'failed' => $failed,
                'errors' => $errors
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Attendance sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'error' => \App\Support\UserError::message($e, 'synchronize attendance')
            ], 500);
        }
    }

    /**
     * API Endpoint: Get employees for mapping
     */
    public function getEmployees(Request $request)
    {
        try {
            $apiKey = $request->header('X-API-Key');
            if (!$apiKey) {
                return response()->json(['success' => false, 'error' => 'API key required'], 401);
            }

            $device = BiometricDevice::where('api_key', $apiKey)
                ->where('is_active', true)
                ->first();

            if (!$device) {
                return response()->json(['success' => false, 'error' => 'Invalid API key'], 401);
            }

            $employees = Employee::where('account_id', $device->account_id)
                ->where('employment_status', 'active')
                ->get(['id', 'employee_code', 'first_name', 'last_name', 'biometric_id']);

            return response()->json([
                'success' => true,
                'employees' => $employees
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to fetch employees', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => \App\Support\UserError::message($e, 'load employees')
            ], 500);
        }
    }

    /**
     * API Endpoint: Update employee biometric mapping
     */
    public function updateEmployeeMapping(Request $request)
    {
        try {
            $apiKey = $request->header('X-API-Key');
            if (!$apiKey) {
                return response()->json(['success' => false, 'error' => 'API key required'], 401);
            }

            $device = BiometricDevice::where('api_key', $apiKey)
                ->where('is_active', true)
                ->first();

            if (!$device) {
                return response()->json(['success' => false, 'error' => 'Invalid API key'], 401);
            }

            $request->validate([
                'employee_id' => 'required|integer',
                'biometric_id' => 'nullable|string'
            ]);

            $employee = Employee::where('account_id', $device->account_id)
                ->where('id', $request->employee_id)
                ->first();

            if (!$employee) {
                return response()->json(['success' => false, 'error' => 'Employee not found'], 404);
            }

            $employee->update(['biometric_id' => $request->biometric_id]);

            return response()->json([
                'success' => true,
                'message' => 'Employee mapping updated successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to update employee mapping', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => \App\Support\UserError::message($e, 'update the employee mapping')
            ], 500);
        }
    }
}
