<?php
// app/Http/Controllers/SettingsController.php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\BiometricDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    /**
     * Display attendance settings page.
     */
    public function attendance()
    {
        $account = auth()->user()->account;

        // Get biometric devices for this account
        $devices = BiometricDevice::where('account_id', $account->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('settings.attendance', compact('account', 'devices'));
    }

    /**
     * Update attendance mode, shift settings, and working hours.
     */
    public function updateAttendance(Request $request)
    {
        $account = auth()->user()->account;

        // ✅ Validate attendance_mode, shifts_enabled, and working hours
        $request->validate([
            'attendance_mode' => 'required|in:manual,excel,biometric',
            'shifts_enabled' => 'nullable|boolean',
            'work_start_time' => 'required|date_format:H:i',
            'work_end_time' => 'required|date_format:H:i',
            'standard_working_hours' => 'required|numeric|min:1|max:24',
        ]);

        $oldMode = $account->attendance_mode;
        $newMode = $request->attendance_mode;

        // ✅ Capture old shifts state for audit log
        $oldShiftsEnabled = $account->shifts_enabled ?? false;
        $newShiftsEnabled = $request->filled('shifts_enabled');

        DB::beginTransaction();

        try {
            // Update attendance settings
            $settings = $account->settings ?? [];
            $settings['attendance_mode'] = $newMode;
            $settings['work_start_time'] = $request->work_start_time;
            $settings['work_end_time'] = $request->work_end_time;
            $settings['standard_working_hours'] = $request->standard_working_hours;
            $account->settings = $settings;

            // ✅ Update shifts_enabled toggle
            $account->shifts_enabled = $newShiftsEnabled;

            $account->save();

            // Build audit log message
            $changes = ["Attendance mode: {$oldMode} → {$newMode}"];
            $changes[] = "Working hours: {$request->work_start_time}-{$request->work_end_time} ({$request->standard_working_hours} hrs)";
            if ($oldShiftsEnabled !== $newShiftsEnabled) {
                $changes[] = "Shifts: " . ($oldShiftsEnabled ? 'enabled' : 'disabled') . " → " . ($newShiftsEnabled ? 'enabled' : 'disabled');
            }

            // Log the change
            \App\Models\AuditLog::log(
                $account->id,
                auth()->id(),
                'attendance_settings_updated',
                $account,
                implode(' | ', $changes)
            );

            DB::commit();

            return redirect()
                ->route('settings.attendance')
                ->with('success', "Settings updated successfully!");

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e));
        }
    }


public function payrollSettings()
{
    $account = auth()->user()->account;

    return view('settings.payroll', compact('account'));
}

public function updatePayrollSettings(Request $request)
{
    $account = auth()->user()->account;

    $request->validate([
        'payroll_mode' => 'required|in:manual,auto,hybrid',
        'auto_payroll_day' => 'required_if:payroll_mode,auto,hybrid|integer|min:1|max:31',
        'payroll_review_deadline_days' => 'required_if:payroll_mode,hybrid|integer|min:1|max:10',
        'auto_approve_payroll' => 'boolean',
        'auto_payroll_time' => 'required_if:payroll_mode,auto,hybrid|date_format:H:i'
    ]);

    $settings = $account->settings ?? [];
    $settings['payroll_mode'] = $request->payroll_mode;
    $settings['auto_payroll_day'] = $request->auto_payroll_day ?? 25;
    $settings['payroll_review_deadline_days'] = $request->payroll_review_deadline_days ?? 3;
    $settings['auto_approve_payroll'] = $request->boolean('auto_approve_payroll');
    $settings['auto_payroll_time'] = $request->auto_payroll_time ?? '00:00';

    $account->settings = $settings;
    $account->payroll_mode = $settings['payroll_mode'];
    $account->auto_payroll_day = $settings['auto_payroll_day'];
    $account->payroll_review_deadline_days = $settings['payroll_review_deadline_days'];
    $account->auto_approve_payroll = $settings['auto_approve_payroll'];
    $account->auto_payroll_time = $settings['auto_payroll_time'];
    $account->save();

    return redirect()
        ->route('settings.payroll')
        ->with('success', 'Payroll settings updated successfully');
}
}
