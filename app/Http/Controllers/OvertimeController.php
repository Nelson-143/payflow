<?php
// app/Http/Controllers/OvertimeController.php

namespace App\Http\Controllers;

use App\Models\OvertimeRequest;
use App\Models\OvertimeRule;
use App\Models\Employee;
use App\Models\AttendanceSummary;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OvertimeController extends Controller
{
    /**
     * Display a listing of overtime requests.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = OvertimeRequest::with(['employee', 'approver'])
            ->where('account_id', $accountId);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('date_from')) {
            $query->where('overtime_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('overtime_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $overtimeRequests = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('perPage', 15));

        // Get statistics
        $stats = [
            'pending' => OvertimeRequest::where('account_id', $accountId)->where('status', 'pending')->count(),
            'approved' => OvertimeRequest::where('account_id', $accountId)->where('status', 'approved')->count(),
            'rejected' => OvertimeRequest::where('account_id', $accountId)->where('status', 'rejected')->count(),
            'total_hours' => OvertimeRequest::where('account_id', $accountId)->where('status', 'approved')->sum('hours'),
            'auto_calculated' => OvertimeRequest::where('account_id', $accountId)->where('source', 'auto_calculated')->count(),
            'manual_requests' => OvertimeRequest::where('account_id', $accountId)->where('source', 'manual_request')->count(),
        ];

        // Get employees for filter and creation
        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->with(['salaryStructures' => function($q) {
                $q->active()->whereHas('salaryComponent', function($sq) {
                    $sq->where('component_type', 'basic');
                })->with('salaryComponent');
            }])
            ->orderBy('first_name')
            ->get(['id', 'uuid', 'first_name', 'last_name', 'employee_code']);

        // Get overtime rules for reference
        $overtimeRules = OvertimeRule::where('account_id', $accountId)
            ->active()
            ->orderBy('name')
            ->get();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('overtime.partials.table', compact('overtimeRequests', 'stats'))->render(),
                'pagination' => (string) $overtimeRequests->links(),
                'from' => $overtimeRequests->firstItem(),
                'to' => $overtimeRequests->lastItem(),
                'total' => $overtimeRequests->total()
            ]);
        }

        return view('overtime.index', compact('overtimeRequests', 'employees', 'stats', 'overtimeRules'));
    }

    /**
     * Show form to create overtime request.
     */
    public function create()
    {
        $accountId = auth()->user()->account_id;

        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->with(['salaryStructures' => function($q) {
                $q->active()->whereHas('salaryComponent', function($sq) {
                    $sq->where('component_type', 'basic');
                })->with('salaryComponent');
            }])
            ->orderBy('first_name')
            ->get(['id', 'uuid', 'first_name', 'last_name', 'employee_code']);

        $overtimeRules = OvertimeRule::where('account_id', $accountId)
            ->active()
            ->orderBy('name')
            ->get();

        return view('overtime.create', compact('employees', 'overtimeRules'));
    }

    /**
     * Store a new overtime request.
     */
    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'overtime_date' => 'required|date',
            'hours' => 'required|numeric|min:0.5|max:24',
            'multiplier' => 'required|numeric|min:1|max:3',
            'reason' => 'required|string|min:10',
            'source' => 'required|in:auto_calculated,manual_request',
            'status' => 'nullable|in:pending,approved,rejected'
        ]);

        DB::beginTransaction();

        try {
            $overtime = OvertimeRequest::create([
                'uuid' => Str::uuid(),
                'account_id' => $accountId,
                'employee_id' => $request->employee_id,
                'overtime_date' => $request->overtime_date,
                'hours' => $request->hours,
                'multiplier' => $request->multiplier,
                'reason' => $request->reason,
                'source' => $request->source,
                'status' => $request->status ?? 'pending'
            ]);

            // If status is approved, set approval details
            if ($request->status === 'approved') {
                $overtime->approve(auth()->id());
            }

            AuditLog::log(
                $accountId,
                auth()->id(),
                'created',
                $overtime,
                "Created overtime request for {$overtime->employee->full_name} - {$overtime->hours} hours on {$overtime->overtime_date}"
            );

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Overtime request created successfully',
                    'overtime' => $overtime
                ]);
            }

            return redirect()
                ->route('overtime.index')
                ->with('success', 'Overtime request created successfully');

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
                ->with('error', \App\Support\UserError::message($e))
                ->withInput();
        }
    }

    /**
     * Display the specified overtime request.
     */
    public function show($uuid)
    {
        $accountId = auth()->user()->account_id;

        $overtime = OvertimeRequest::with(['employee', 'approver', 'attendanceSummary'])
            ->where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('overtime.show', compact('overtime'));
    }

    /**
     * Approve overtime request.
     */
    public function approve($uuid)
    {
        $accountId = auth()->user()->account_id;

        $overtime = OvertimeRequest::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($overtime->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => "Cannot approve overtime that is already {$overtime->status}"
            ], 422);
        }

        DB::beginTransaction();

        try {
            $overtime->approve(auth()->id());

            AuditLog::log(
                $accountId,
                auth()->id(),
                'approved',
                $overtime,
                "Approved overtime request for {$overtime->employee->full_name} - {$overtime->hours} hours"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Overtime request approved successfully'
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
     * Reject overtime request.
     */
    public function reject(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'rejection_reason' => 'required|string|min:10'
        ]);

        $overtime = OvertimeRequest::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($overtime->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => "Cannot reject overtime that is already {$overtime->status}"
            ], 422);
        }

        DB::beginTransaction();

        try {
            $overtime->reject(auth()->id(), $request->rejection_reason);

            AuditLog::log(
                $accountId,
                auth()->id(),
                'rejected',
                $overtime,
                "Rejected overtime request for {$overtime->employee->full_name} - Reason: {$request->rejection_reason}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Overtime request rejected successfully'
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
     * Delete overtime request.
     */
    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;

        $overtime = OvertimeRequest::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($overtime->status === 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete approved overtime request'
            ], 422);
        }

        DB::beginTransaction();

        try {
            $employeeName = $overtime->employee->full_name;
            $hours = $overtime->hours;

            $overtime->delete();

            AuditLog::log(
                $accountId,
                auth()->id(),
                'deleted',
                $overtime,
                "Deleted overtime request for {$employeeName} - {$hours} hours"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Overtime request deleted successfully'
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
     * Auto-calculate overtime from attendance.
     */
    public function autoCalculate(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from'
        ]);

        $employee = Employee::find($request->employee_id);
        $dateFrom = Carbon::parse($request->date_from);
        $dateTo = Carbon::parse($request->date_to);

        // Get attendance summaries for the period
        $attendanceSummaries = AttendanceSummary::where('account_id', $accountId)
            ->where('employee_id', $employee->id)
            ->whereBetween('attendance_date', [$dateFrom, $dateTo])
            ->where('overtime_hours', '>', 0)
            ->get();

        $createdCount = 0;
        $updatedCount = 0;

        DB::beginTransaction();

        try {
            foreach ($attendanceSummaries as $summary) {
                if ($summary->overtime_hours <= 0) continue;

                // Check if overtime already exists for this date
                $existing = OvertimeRequest::where('account_id', $accountId)
                    ->where('employee_id', $employee->id)
                    ->where('overtime_date', $summary->attendance_date)
                    ->first();

                if ($existing) {
                    $existing->update([
                        'hours' => $summary->overtime_hours,
                        'source' => 'auto_calculated',
                        'attendance_summary_id' => $summary->id
                    ]);
                    $updatedCount++;
                } else {
                    OvertimeRequest::create([
                        'uuid' => Str::uuid(),
                        'account_id' => $accountId,
                        'employee_id' => $employee->id,
                        'attendance_summary_id' => $summary->id,
                        'overtime_date' => $summary->attendance_date,
                        'hours' => $summary->overtime_hours,
                        'multiplier' => 1.5,
                        'reason' => 'Auto-calculated from attendance',
                        'source' => 'auto_calculated',
                        'status' => 'pending'
                    ]);
                    $createdCount++;
                }
            }

            AuditLog::log(
                $accountId,
                auth()->id(),
                'auto_calculate',
                null,
                "Auto-calculated overtime for {$employee->full_name}: created {$createdCount}, updated {$updatedCount}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Auto-calculated overtime: {$createdCount} created, {$updatedCount} updated",
                'created' => $createdCount,
                'updated' => $updatedCount
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => \App\Support\UserError::message($e)
            ], 500);
        }
    }
}
