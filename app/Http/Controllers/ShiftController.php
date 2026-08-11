<?php
// app/Http/Controllers/ShiftController.php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\EmployeeShift;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ShiftController extends Controller
{
    /**
     * Display a listing of shifts.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = Shift::where('account_id', $accountId);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('shift_type')) {
            $query->where('shift_type', $request->shift_type);
        }

        $shifts = $query->orderBy('is_default', 'desc')
            ->orderBy('name')
            ->paginate($request->get('perPage', 15));

        $stats = [
            'total' => Shift::where('account_id', $accountId)->count(),
            'active' => Shift::where('account_id', $accountId)->where('is_active', true)->count(),
            'default' => Shift::where('account_id', $accountId)->where('is_default', true)->count(),
        ];

        if ($request->ajax()) {
            return response()->json([
                'html' => view('shifts.partials.table', compact('shifts', 'stats'))->render(),
                'pagination' => (string) $shifts->links(),
                'from' => $shifts->firstItem(),
                'to' => $shifts->lastItem(),
                'total' => $shifts->total()
            ]);
        }

        return view('shifts.index', compact('shifts', 'stats'));
    }

    /**
     * Show form to create shift.
     */
    public function create()
    {
        $accountId = auth()->user()->account_id;
        $hasDefault = Shift::where('account_id', $accountId)->where('is_default', true)->exists();

        return view('shifts.create', compact('hasDefault'));
    }

    /**
     * Store a new shift.
     */
    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:shifts,code,NULL,id,account_id,' . $accountId,
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i|after:break_start',
            'shift_type' => 'required|in:fixed,rotating,flexible',
            'grace_minutes_late' => 'integer|min:0|max:120',
            'grace_minutes_early_departure' => 'integer|min:0|max:120',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'overtime_rules' => 'nullable|array',
            'night_shift_differential' => 'nullable|array'
        ]);

        // If this is set as default, remove other defaults
        if ($request->boolean('is_default')) {
            Shift::where('account_id', $accountId)
                ->where('is_default', true)
                ->update(['is_default' => false]);
        }

        DB::beginTransaction();

        try {
            $shift = Shift::create([
                'uuid' => Str::uuid(),
                'account_id' => $accountId,
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'break_start' => $request->break_start,
                'break_end' => $request->break_end,
                'shift_type' => $request->shift_type,
                'overtime_rules' => $request->overtime_rules,
                'night_shift_differential' => $request->night_shift_differential,
                'grace_minutes_late' => $request->grace_minutes_late ?? 15,
                'grace_minutes_early_departure' => $request->grace_minutes_early_departure ?? 15,
                'is_default' => $request->boolean('is_default'),
                'is_active' => $request->boolean('is_active', true)
            ]);

            DB::commit();

            return redirect()
                ->route('shifts.index')
                ->with('success', 'Shift created successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e))
                ->withInput();
        }
    }

    /**
     * Show shift details.
     */
    public function show($uuid)
    {
        $accountId = auth()->user()->account_id;

        $shift = Shift::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        // Get employees assigned to this shift
        $assignedEmployees = EmployeeShift::with('employee')
            ->where('shift_id', $shift->id)
            ->where('is_active', true)
            ->get();

        return view('shifts.show', compact('shift', 'assignedEmployees'));
    }

    /**
     * Show form to edit shift.
     */
    public function edit($uuid)
    {
        $accountId = auth()->user()->account_id;

        $shift = Shift::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $hasDefault = Shift::where('account_id', $accountId)
            ->where('is_default', true)
            ->where('id', '!=', $shift->id)
            ->exists();

        return view('shifts.edit', compact('shift', 'hasDefault'));
    }

    /**
     * Update shift.
     */
    public function update(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $shift = Shift::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:shifts,code,' . $shift->id . ',id,account_id,' . $accountId,
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i|after:break_start',
            'shift_type' => 'required|in:fixed,rotating,flexible',
            'grace_minutes_late' => 'integer|min:0|max:120',
            'grace_minutes_early_departure' => 'integer|min:0|max:120',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'overtime_rules' => 'nullable|array',
            'night_shift_differential' => 'nullable|array'
        ]);

        // If this is set as default, remove other defaults
        if ($request->boolean('is_default') && !$shift->is_default) {
            Shift::where('account_id', $accountId)
                ->where('is_default', true)
                ->update(['is_default' => false]);
        }

        DB::beginTransaction();

        try {
            $shift->update([
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'break_start' => $request->break_start,
                'break_end' => $request->break_end,
                'shift_type' => $request->shift_type,
                'overtime_rules' => $request->overtime_rules,
                'night_shift_differential' => $request->night_shift_differential,
                'grace_minutes_late' => $request->grace_minutes_late ?? 15,
                'grace_minutes_early_departure' => $request->grace_minutes_early_departure ?? 15,
                'is_default' => $request->boolean('is_default'),
                'is_active' => $request->boolean('is_active', true)
            ]);

            DB::commit();

            return redirect()
                ->route('shifts.show', $shift->uuid)
                ->with('success', 'Shift updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e))
                ->withInput();
        }
    }

    /**
     * Delete shift.
     */
    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;

        $shift = Shift::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        // Check if shift is assigned to any employees
        if ($shift->employeeShifts()->count() > 0) {
            return redirect()
                ->back()
                ->with('error', 'Cannot delete shift that is assigned to employees. Deactivate it instead.');
        }

        DB::beginTransaction();

        try {
            $shift->delete();

            DB::commit();

            return redirect()
                ->route('shifts.index')
                ->with('success', 'Shift deleted successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', \App\Support\UserError::message($e));
        }
    }

    /**
     * Assign shift to employee.
     */
    public function assignEmployee(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $shift = Shift::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after:effective_from',
            'rotation_pattern' => 'nullable|array'
        ]);

        DB::beginTransaction();

        try {
            // Deactivate existing active shift for this employee
            EmployeeShift::where('employee_id', $request->employee_id)
                ->where('is_active', true)
                ->update(['is_active' => false, 'effective_to' => now()]);

            // Create new assignment
            EmployeeShift::create([
                'employee_id' => $request->employee_id,
                'shift_id' => $shift->id,
                'effective_from' => $request->effective_from,
                'effective_to' => $request->effective_to,
                'rotation_pattern' => $request->rotation_pattern,
                'rotation_start_date' => $request->rotation_start_date,
                'is_active' => true
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Shift assigned successfully'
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
     * Get shifts list for dropdown.
     */
    public function getList(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $shifts = Shift::where('account_id', $accountId)
            ->where('is_active', true)
            ->orderBy('is_default', 'desc')
            ->orderBy('name')
            ->get(['id', 'uuid', 'name', 'code', 'shift_type', 'start_time', 'end_time']);

        return response()->json($shifts);
    }
}
