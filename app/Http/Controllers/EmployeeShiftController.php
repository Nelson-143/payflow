<?php
// app/Http/Controllers/EmployeeShiftController.php

namespace App\Http\Controllers;

use App\Models\EmployeeShift;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\AuditLog;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmployeeShiftController extends Controller
{
    /**
     * Display employee shift assignments.
     *
     */

// app/Http/Controllers/EmployeeShiftController.php - Add this method

/**
 * Display all employees with their current shifts.
 */
public function allShifts(Request $request)
{
    $accountId = auth()->user()->account_id;

    $query = Employee::with(['activeShift.shift', 'branch'])
        ->where('account_id', $accountId)
        ->where('employment_status', 'active');

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('employee_code', 'like', "%{$search}%");
        });
    }

    if ($request->filled('branch_id')) {
        $query->where('branch_id', $request->branch_id);
    }

    $employees = $query->orderBy('first_name')
        ->paginate($request->get('perPage', 15));

    $branches = Branch::where('account_id', $accountId)->get();

    return view('employee-shifts.all', compact('employees', 'branches'));
}

    public function index($employeeUuid)
    {
        $accountId = auth()->user()->account_id;

        $employee = Employee::where('account_id', $accountId)
            ->where('uuid', $employeeUuid)
            ->firstOrFail();

        // Get current active shift
        $currentShift = EmployeeShift::with('shift')
            ->where('employee_id', $employee->id)
            ->where('is_active', true)
            ->active()
            ->first();

        // Get shift history
        $shiftHistory = EmployeeShift::with('shift')
            ->where('employee_id', $employee->id)
            ->orderBy('effective_from', 'desc')
            ->paginate(10);

        // Get upcoming shift schedule for next 30 days
        $upcomingSchedule = [];
        if ($currentShift) {
            $startDate = Carbon::now();
            $endDate = Carbon::now()->addDays(30);
            $upcomingSchedule = $currentShift->getShiftSchedule($startDate, $endDate);
        }

        // Get all available shifts for assignment
        $availableShifts = Shift::where('account_id', $accountId)
            ->where('is_active', true)
            ->orderBy('is_default', 'desc')
            ->orderBy('name')
            ->get();

        return view('employee-shifts.index', compact(
            'employee',
            'currentShift',
            'shiftHistory',
            'upcomingSchedule',
            'availableShifts'
        ));
    }

    /**
     * Assign shift to employee.
     */
    public function assign(Request $request, $employeeUuid)
    {
        $accountId = auth()->user()->account_id;

        $employee = Employee::where('account_id', $accountId)
            ->where('uuid', $employeeUuid)
            ->firstOrFail();

        $request->validate([
            'shift_id' => 'required|exists:shifts,id',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after:effective_from',
            'rotation_pattern' => 'nullable|array'
        ]);

        $shift = Shift::where('account_id', $accountId)
            ->where('id', $request->shift_id)
            ->firstOrFail();

        DB::beginTransaction();

        try {
            // Deactivate existing active shifts
            EmployeeShift::where('employee_id', $employee->id)
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                    'effective_to' => Carbon::parse($request->effective_from)->subDay()
                ]);

            // Create new assignment
            $assignment = EmployeeShift::create([
                'employee_id' => $employee->id,
                'shift_id' => $shift->id,
                'effective_from' => $request->effective_from,
                'effective_to' => $request->effective_to,
                'rotation_pattern' => $request->rotation_pattern,
                'rotation_start_date' => $request->rotation_start_date ?? $request->effective_from,
                'is_active' => true
            ]);

            AuditLog::log(
                $accountId,
                auth()->id(),
                'shift_assigned',
                $employee,
                "Assigned shift '{$shift->name}' to employee {$employee->full_name} effective from {$request->effective_from}"
            );

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Shift assigned successfully',
                    'assignment' => $assignment
                ]);
            }

            return redirect()
                ->route('employee-shifts.index', $employee->uuid)
                ->with('success', 'Shift assigned successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => \App\Support\UserError::message($e)
                ], 500);
            }

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Update existing shift assignment.
     */
    public function update(Request $request, $assignmentUuid)
    {
        $accountId = auth()->user()->account_id;

        $assignment = EmployeeShift::with('employee')
            ->whereHas('employee', function($q) use ($accountId) {
                $q->where('account_id', $accountId);
            })
            ->where('uuid', $assignmentUuid)
            ->firstOrFail();

        $request->validate([
            'effective_to' => 'nullable|date|after:effective_from',
            'is_active' => 'boolean'
        ]);

        DB::beginTransaction();

        try {
            $assignment->update([
                'effective_to' => $request->effective_to,
                'is_active' => $request->boolean('is_active', $assignment->is_active)
            ]);

            AuditLog::log(
                $accountId,
                auth()->id(),
                'shift_updated',
                $assignment->employee,
                "Updated shift assignment for {$assignment->employee->full_name}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Shift assignment updated successfully'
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
     * Remove shift assignment.
     */
    public function destroy($assignmentUuid)
    {
        $accountId = auth()->user()->account_id;

        $assignment = EmployeeShift::with('employee')
            ->whereHas('employee', function($q) use ($accountId) {
                $q->where('account_id', $accountId);
            })
            ->where('uuid', $assignmentUuid)
            ->firstOrFail();

        DB::beginTransaction();

        try {
            $assignment->delete();

            AuditLog::log(
                $accountId,
                auth()->id(),
                'shift_removed',
                $assignment->employee,
                "Removed shift assignment from {$assignment->employee->full_name}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Shift assignment removed successfully'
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
     * Get employee's current shift for API.
     */
    public function getCurrentShift($employeeUuid)
    {
        $accountId = auth()->user()->account_id;

        $employee = Employee::where('account_id', $accountId)
            ->where('uuid', $employeeUuid)
            ->firstOrFail();

        $currentShift = EmployeeShift::with('shift')
            ->where('employee_id', $employee->id)
            ->where('is_active', true)
            ->active()
            ->first();

        if ($currentShift) {
            $shiftForToday = $currentShift->getShiftForDate(Carbon::now());

            return response()->json([
                'success' => true,
                'has_shift' => true,
                'shift' => [
                    'id' => $shiftForToday->id,
                    'name' => $shiftForToday->name,
                    'code' => $shiftForToday->code,
                    'start_time' => $shiftForToday->start_time,
                    'end_time' => $shiftForToday->end_time,
                    'shift_type' => $shiftForToday->shift_type,
                    'grace_minutes_late' => $shiftForToday->grace_minutes_late,
                    'grace_minutes_early_departure' => $shiftForToday->grace_minutes_early_departure
                ]
            ]);
        }

        // Get default shift if exists
        $defaultShift = Shift::where('account_id', $accountId)
            ->where('is_default', true)
            ->first();

        if ($defaultShift) {
            return response()->json([
                'success' => true,
                'has_shift' => true,
                'shift' => [
                    'id' => $defaultShift->id,
                    'name' => $defaultShift->name,
                    'code' => $defaultShift->code,
                    'start_time' => $defaultShift->start_time,
                    'end_time' => $defaultShift->end_time,
                    'shift_type' => $defaultShift->shift_type,
                    'grace_minutes_late' => $defaultShift->grace_minutes_late,
                    'grace_minutes_early_departure' => $defaultShift->grace_minutes_early_departure
                ]
            ]);
        }

        return response()->json([
            'success' => true,
            'has_shift' => false,
            'message' => 'No shift assigned'
        ]);
    }

    /**
     * Get employee's shift schedule for a date range.
     */
    public function getSchedule(Request $request, $employeeUuid)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        $employee = Employee::where('account_id', $accountId)
            ->where('uuid', $employeeUuid)
            ->firstOrFail();

        $currentShift = EmployeeShift::with('shift')
            ->where('employee_id', $employee->id)
            ->where('is_active', true)
            ->active()
            ->first();

        $schedule = [];

        if ($currentShift) {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);
            $schedule = $currentShift->getShiftSchedule($startDate, $endDate);
        }

        return response()->json([
            'success' => true,
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->full_name,
                'code' => $employee->employee_code
            ],
            'schedule' => array_map(function($item) {
                return [
                    'date' => $item['date']->format('Y-m-d'),
                    'day' => $item['date']->format('l'),
                    'shift_name' => $item['shift_name'],
                    'start_time' => $item['start_time'],
                    'end_time' => $item['end_time']
                ];
            }, $schedule)
        ]);
    }
}
