<?php
// app/Services/AttendanceProcessor.php

namespace App\Services;

use App\Models\Attendance;
use App\Models\EmployeeShift;
use App\Models\Shift;
use Carbon\Carbon;

class AttendanceProcessor
{
    public function processAttendance($employee, $date, $checkIn, $checkOut)
    {
        $employee->loadMissing('account');

        if (!$employee->account?->shifts_enabled) {
            return $this->processDefaultAttendance($employee, $date, $checkIn, $checkOut);
        }

        // Get employee's shift for this date
        $shift = $this->getEmployeeShift($employee, $date);

        if (!$shift) {
            // No shift assigned - use default logic
            return $this->processDefaultAttendance($employee, $date, $checkIn, $checkOut);
        }

        // Process based on shift type
        switch ($shift->shift_type) {
            case 'fixed':
                return $this->processFixedShift($employee, $date, $checkIn, $checkOut, $shift);
            case 'rotating':
                return $this->processRotatingShift($employee, $date, $checkIn, $checkOut, $shift);
            case 'flexible':
                return $this->processFlexibleShift($employee, $date, $checkIn, $checkOut, $shift);
            default:
                return $this->processDefaultAttendance($employee, $date, $checkIn, $checkOut);
        }
    }

    private function processFixedShift($employee, $date, $checkIn, $checkOut, $shift)
    {
        $scheduledStart = Carbon::parse($shift->start_time);
        $scheduledEnd = Carbon::parse($shift->end_time);

        // Apply grace period
        $lateMinutes = 0;
        if ($checkIn) {
            $actualStart = Carbon::parse($checkIn);
            if ($actualStart->gt($scheduledStart)) {
                $lateMinutes = $actualStart->diffInMinutes($scheduledStart);
                if ($lateMinutes <= $shift->grace_minutes_late) {
                    $lateMinutes = 0; // Within grace period
                }
            }
        }

        // Calculate total hours
        $totalHours = 0;
        $overtimeHours = 0;

        if ($checkIn && $checkOut) {
            $actualStart = Carbon::parse($checkIn);
            $actualEnd = Carbon::parse($checkOut);

            if ($actualEnd->lessThan($actualStart)) {
                $actualEnd->addDay();
            }

            $totalHours = $actualEnd->diffInMinutes($actualStart) / 60;

            // Calculate overtime based on shift rules
            $regularHours = $shift->duration;
            if ($totalHours > $regularHours) {
                $overtimeHours = $totalHours - $regularHours;
            }
        }

        // Determine status
        $status = 'present';
        if (!$checkIn) {
            $status = 'absent';
        } elseif ($lateMinutes > 0) {
            $status = 'late';
        } elseif ($totalHours < ($shift->duration / 2)) {
            $status = 'half_day';
        }

        return [
            'shift_id' => $shift->id,
            'shift_name' => $shift->name,
            'scheduled_start' => $shift->start_time,
            'scheduled_end' => $shift->end_time,
            'total_hours' => round($totalHours, 2),
            'overtime_hours' => round($overtimeHours, 2),
            'late_minutes' => $lateMinutes,
            'status' => $status,
            'grace_period_applied' => $lateMinutes <= $shift->grace_minutes_late && $lateMinutes > 0
        ];
    }

    private function processRotatingShift($employee, $date, $checkIn, $checkOut, $shift)
    {
        // Rotating shifts use the same logic as fixed, but shift may change daily
        return $this->processFixedShift($employee, $date, $checkIn, $checkOut, $shift);
    }

    private function processFlexibleShift($employee, $date, $checkIn, $checkOut, $shift)
    {
        // Flexible shifts - employees can choose start time but must work required hours
        $requiredHours = $shift->duration;

        $totalHours = 0;
        if ($checkIn && $checkOut) {
            $actualStart = Carbon::parse($checkIn);
            $actualEnd = Carbon::parse($checkOut);

            if ($actualEnd->lessThan($actualStart)) {
                $actualEnd->addDay();
            }

            $totalHours = $actualEnd->diffInMinutes($actualStart) / 60;
        }

        $status = 'present';
        if (!$checkIn) {
            $status = 'absent';
        } elseif ($totalHours < ($requiredHours / 2)) {
            $status = 'half_day';
        }

        // No late penalty for flexible shifts
        return [
            'shift_id' => $shift->id,
            'shift_name' => $shift->name,
            'scheduled_start' => null,
            'scheduled_end' => null,
            'total_hours' => round($totalHours, 2),
            'overtime_hours' => $totalHours > $requiredHours ? round($totalHours - $requiredHours, 2) : 0,
            'late_minutes' => 0,
            'status' => $status,
            'grace_period_applied' => false
        ];
    }

    private function processDefaultAttendance($employee, $date, $checkIn, $checkOut)
    {
        // Default logic when no shift is assigned
        $totalHours = 0;
        $status = 'present';

        if ($checkIn && $checkOut) {
            $actualStart = Carbon::parse($checkIn);
            $actualEnd = Carbon::parse($checkOut);

            if ($actualEnd->lessThan($actualStart)) {
                $actualEnd->addDay();
            }

            $totalHours = $actualEnd->diffInMinutes($actualStart) / 60;
        }

        if (!$checkIn) {
            $status = 'absent';
        }

        return [
            'shift_id' => null,
            'shift_name' => null,
            'scheduled_start' => null,
            'scheduled_end' => null,
            'total_hours' => round($totalHours, 2),
            'overtime_hours' => 0,
            'late_minutes' => 0,
            'status' => $status,
            'grace_period_applied' => false
        ];
    }

    private function getEmployeeShift($employee, $date)
    {
        $employeeShift = EmployeeShift::where('employee_id', $employee->id)
            ->active($date)
            ->first();

        if ($employeeShift) {
            return $employeeShift->getShiftForDate($date);
        }

        // Return default shift for account
        return Shift::where('account_id', $employee->account_id)
            ->where('is_default', true)
            ->where('is_active', true)
            ->first();
    }
}
