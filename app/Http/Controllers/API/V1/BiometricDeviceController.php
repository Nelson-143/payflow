<?php
// app/Http/Controllers/Api/BiometricDeviceController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BiometricDevice;
use App\Models\Employee;
use App\Models\AttendanceSyncLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BiometricDeviceController extends Controller
{
    /**
     * List devices for the account.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $devices = BiometricDevice::where('account_id', $accountId)
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('perPage', 15));

        return response()->json([
            'success' => true,
            'data' => $devices
        ]);
    }

    /**
     * Register a new biometric device.
     */
    public function register(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'device_name' => 'required|string|max:255',
            'device_type' => 'required|in:zkteco,biotime,other',
            'ip_address' => 'required|ip',
            'port' => 'required|integer|min:1|max:65535',
            'serial_number' => 'nullable|string|max:100',
            'sync_frequency' => 'nullable|in:realtime,hourly,daily,manual'
        ]);

        // Check if device already exists with same IP for this account
        $existing = BiometricDevice::where('account_id', $accountId)
            ->where('ip_address', $request->ip_address)
            ->where('is_active', true)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Device already registered with this IP address',
                'device' => $existing
            ], 409);
        }

        DB::beginTransaction();

        try {
            $device = BiometricDevice::create([
                'uuid' => Str::uuid(),
                'account_id' => $accountId,
                'device_name' => $request->device_name,
                'device_type' => $request->device_type,
                'ip_address' => $request->ip_address,
                'port' => $request->port,
                'serial_number' => $request->serial_number,
                'api_key' => Str::random(40),
                'sync_frequency' => $request->sync_frequency ?? 'manual',
                'is_active' => true
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Device registered successfully',
                'device' => [
                    'id' => $device->id,
                    'uuid' => $device->uuid,
                    'device_name' => $device->device_name,
                    'ip_address' => $device->ip_address,
                    'port' => $device->port,
                    'api_key' => $device->api_key,
                    'sync_frequency' => $device->sync_frequency
                ]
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
     * Get device configuration for agent (via API key).
     */
    public function getConfig(Request $request)
    {
        $device = $this->validateApiKey($request);
        if (!$device) {
            return response()->json(['error' => 'Invalid API Key'], 401);
        }

        return response()->json([
            'success' => true,
            'device' => [
                'id' => $device->id,
                'uuid' => $device->uuid,
                'account_id' => $device->account_id,
                'device_name' => $device->device_name,
                'device_type' => $device->device_type,
                'ip_address' => $device->ip_address,
                'port' => $device->port,
                'sync_frequency' => $device->sync_frequency,
                'last_sync_at' => $device->last_sync_at
            ]
        ]);
    }

    /**
     * Receive heartbeat from agent.
     */
    public function heartbeat(Request $request)
    {
        $device = $this->validateApiKey($request);
        if (!$device) {
            return response()->json(['error' => 'Invalid API Key'], 401);
        }

        $request->validate([
            'status' => 'required|in:online,offline',
            'pending_records' => 'integer',
            'device_status' => 'nullable|string'
        ]);

        // Update device last seen
        $device->update([
            'last_sync_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Heartbeat received',
            'device_id' => $device->id
        ]);
    }

    /**
     * Get employees for agent mapping (scoped to account).
     */
    public function getEmployees(Request $request)
    {
        $device = $this->validateApiKey($request);
        if (!$device) {
            return response()->json(['error' => 'Invalid API Key'], 401);
        }

        $employees = Employee::where('account_id', $device->account_id)
            ->where('employment_status', 'active')
            ->select('id', 'uuid', 'employee_code', 'first_name', 'last_name', 'biometric_id')
            ->orderBy('first_name')
            ->get()
            ->map(function($employee) {
                return [
                    'id' => $employee->id,
                    'uuid' => $employee->uuid,
                    'employee_code' => $employee->employee_code,
                    'name' => $employee->first_name . ' ' . $employee->last_name,
                    'biometric_id' => $employee->biometric_id
                ];
            });

        return response()->json([
            'success' => true,
            'employees' => $employees,
            'total' => $employees->count(),
            'account_id' => $device->account_id
        ]);
    }

    /**
     * Update employee biometric ID mapping (scoped to account).
     */
    public function updateEmployeeMapping(Request $request)
    {
        $device = $this->validateApiKey($request);
        if (!$device) {
            return response()->json(['error' => 'Invalid API Key'], 401);
        }

        $request->validate([
            'employee_id' => 'required|integer',
            'biometric_id' => 'required|string|max:50'
        ]);

        // Verify employee belongs to the same account
        $employee = Employee::where('account_id', $device->account_id)
            ->where('id', $request->employee_id)
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Employee not found'
            ], 404);
        }

        // Check if biometric_id already assigned to another employee in same account
        $existing = Employee::where('account_id', $device->account_id)
            ->where('biometric_id', $request->biometric_id)
            ->where('id', '!=', $employee->id)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => "Biometric ID '{$request->biometric_id}' is already assigned to {$existing->first_name} {$existing->last_name}"
            ], 409);
        }

        $employee->update(['biometric_id' => $request->biometric_id]);

        return response()->json([
            'success' => true,
            'message' => 'Employee mapping updated successfully',
            'employee' => [
                'id' => $employee->id,
                'employee_code' => $employee->employee_code,
                'name' => $employee->first_name . ' ' . $employee->last_name,
                'biometric_id' => $employee->biometric_id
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
