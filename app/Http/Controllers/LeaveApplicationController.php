<?php
// app/Http/Controllers/LeaveApplicationController.php

namespace App\Http\Controllers;

use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\Employee;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LeaveApplicationController extends Controller
{
    /**
     * Display a listing of leave applications.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = LeaveApplication::with(['employee', 'leaveType', 'approver'])
            ->where('account_id', $accountId);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->leave_type_id);
        }

        if ($request->filled('date_from')) {
            $query->where('start_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('end_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $leaveApplications = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('perPage', 15));

        // Get filter data for dropdowns
        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get(['id', 'uuid', 'first_name', 'last_name', 'employee_code']);

        $leaveTypes = LeaveType::where('account_id', $accountId)
            ->orderBy('name')
            ->get(['id', 'uuid', 'name']);

        $statusCounts = [
            'pending' => LeaveApplication::where('account_id', $accountId)->where('status', 'pending')->count(),
            'approved' => LeaveApplication::where('account_id', $accountId)->where('status', 'approved')->count(),
            'rejected' => LeaveApplication::where('account_id', $accountId)->where('status', 'rejected')->count(),
            'cancelled' => LeaveApplication::where('account_id', $accountId)->where('status', 'cancelled')->count(),
        ];

        if ($request->ajax()) {
            return response()->json([
                'html' => view('leave-applications.partials.table', compact('leaveApplications', 'statusCounts'))->render(),
                'pagination' => (string) $leaveApplications->links(),
                'from' => $leaveApplications->firstItem(),
                'to' => $leaveApplications->lastItem(),
                'total' => $leaveApplications->total()
            ]);
        }

        return view('leave-applications.index', compact('leaveApplications', 'employees', 'leaveTypes', 'statusCounts'));
    }

    /**
     * Show the form for creating a new leave application.
     */
    public function create()
    {
        $accountId = auth()->user()->account_id;

        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get(['id', 'uuid', 'first_name', 'last_name', 'employee_code']);

        $leaveTypes = LeaveType::where('account_id', $accountId)
            ->orderBy('name')
            ->get(['id', 'uuid', 'name', 'days_per_year', 'is_paid']);

        return view('leave-applications.create', compact('employees', 'leaveTypes'));
    }

    /**
     * Store a newly created leave application.
     */
    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10',
            'status' => 'nullable|in:pending,approved,rejected,cancelled'
        ]);

        // Calculate days applied
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $daysApplied = $startDate->diffInDays($endDate) + 1;

        DB::beginTransaction();

        try {
            // Check leave balance if status is pending or approved
            if ($request->status != 'rejected' && $request->status != 'cancelled') {
                $leaveType = LeaveType::find($request->leave_type_id);
                $employee = Employee::find($request->employee_id);

                // Get current year leave balance
                $currentYear = Carbon::now()->year;
                $usedDays = LeaveApplication::where('account_id', $accountId)
                    ->where('employee_id', $request->employee_id)
                    ->where('leave_type_id', $request->leave_type_id)
                    ->whereYear('start_date', $currentYear)
                    ->whereIn('status', ['approved', 'pending'])
                    ->sum('days_applied');

                $availableDays = $leaveType->days_per_year - $usedDays;

                if ($daysApplied > $availableDays) {
                    return response()->json([
                        'success' => false,
                        'message' => "Insufficient leave balance. Available: {$availableDays} days, Requested: {$daysApplied} days."
                    ], 422);
                }
            }

            $leaveApplication = LeaveApplication::create([
                'uuid' => Str::uuid(),
                'account_id' => $accountId,
                'employee_id' => $request->employee_id,
                'leave_type_id' => $request->leave_type_id,
                'application_date' => now(),
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'days_applied' => $daysApplied,
                'reason' => $request->reason,
                'status' => $request->status ?? 'pending'
            ]);

            // If status is approved, set approval details
            if ($request->status === 'approved') {
                $leaveApplication->update([
                    'approved_by' => auth()->id(),
                    'approved_at' => now()
                ]);
            }

            // Log the action
            AuditLog::log(
                $accountId,
                auth()->id(),
                'created',
                $leaveApplication,
                "Created leave application for {$leaveApplication->employee->full_name} ({$leaveApplication->leaveType->name})"
            );

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Leave application created successfully',
                    'leave_application' => $leaveApplication
                ]);
            }

            return redirect()
                ->route('leave-applications.index')
                ->with('success', 'Leave application created successfully');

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
     * Display the specified leave application.
     */
    public function show($uuid)
    {
        $accountId = auth()->user()->account_id;

        $leaveApplication = LeaveApplication::with(['employee', 'leaveType', 'approver'])
            ->where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('leave-applications.show', compact('leaveApplication'));
    }

    /**
     * Show the form for editing a leave application.
     */
    public function edit($uuid)
    {
        $accountId = auth()->user()->account_id;

        $leaveApplication = LeaveApplication::with(['employee', 'leaveType'])
            ->where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get(['id', 'uuid', 'first_name', 'last_name', 'employee_code']);

        $leaveTypes = LeaveType::where('account_id', $accountId)
            ->orderBy('name')
            ->get(['id', 'uuid', 'name', 'days_per_year', 'is_paid']);

        return view('leave-applications.edit', compact('leaveApplication', 'employees', 'leaveTypes'));
    }

    /**
     * Update the specified leave application.
     */
    public function update(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $leaveApplication = LeaveApplication::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        // Don't allow editing if already approved or rejected
        if (in_array($leaveApplication->status, ['approved', 'rejected'])) {
            return response()->json([
                'success' => false,
                'message' => "Cannot edit {$leaveApplication->status} leave application"
            ], 422);
        }

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10'
        ]);

        // Calculate days applied
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $daysApplied = $startDate->diffInDays($endDate) + 1;

        DB::beginTransaction();

        try {
            // Check leave balance
            $leaveType = LeaveType::find($request->leave_type_id);
            $currentYear = Carbon::now()->year;

            // Exclude current application from used days calculation
            $usedDays = LeaveApplication::where('account_id', $accountId)
                ->where('employee_id', $request->employee_id)
                ->where('leave_type_id', $request->leave_type_id)
                ->whereYear('start_date', $currentYear)
                ->whereIn('status', ['approved', 'pending'])
                ->where('id', '!=', $leaveApplication->id)
                ->sum('days_applied');

            $availableDays = $leaveType->days_per_year - $usedDays;

            if ($daysApplied > $availableDays) {
                return response()->json([
                    'success' => false,
                    'message' => "Insufficient leave balance. Available: {$availableDays} days, Requested: {$daysApplied} days."
                ], 422);
            }

            $leaveApplication->update([
                'employee_id' => $request->employee_id,
                'leave_type_id' => $request->leave_type_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'days_applied' => $daysApplied,
                'reason' => $request->reason
            ]);

            AuditLog::log(
                $accountId,
                auth()->id(),
                'updated',
                $leaveApplication,
                "Updated leave application for {$leaveApplication->employee->full_name}"
            );

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Leave application updated successfully'
                ]);
            }

            return redirect()
                ->route('leave-applications.index')
                ->with('success', 'Leave application updated successfully');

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
     * Approve a leave application.
     */
    public function approve(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $leaveApplication = LeaveApplication::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($leaveApplication->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => "Cannot approve leave application that is already {$leaveApplication->status}"
            ], 422);
        }

        DB::beginTransaction();

        try {
            $leaveApplication->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now()
            ]);

            AuditLog::log(
                $accountId,
                auth()->id(),
                'approved',
                $leaveApplication,
                "Approved leave application for {$leaveApplication->employee->full_name} ({$leaveApplication->days_applied} days)"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Leave application approved successfully'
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
     * Reject a leave application.
     */
    public function reject(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'rejection_reason' => 'required|string|min:10'
        ]);

        $leaveApplication = LeaveApplication::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($leaveApplication->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => "Cannot reject leave application that is already {$leaveApplication->status}"
            ], 422);
        }

        DB::beginTransaction();

        try {
            $leaveApplication->update([
                'status' => 'rejected',
                'approved_by' => auth()->id(),
                'rejection_reason' => $request->rejection_reason
            ]);

            AuditLog::log(
                $accountId,
                auth()->id(),
                'rejected',
                $leaveApplication,
                "Rejected leave application for {$leaveApplication->employee->full_name} - Reason: {$request->rejection_reason}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Leave application rejected successfully'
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
     * Cancel a leave application.
     */
    public function cancel($uuid)
    {
        $accountId = auth()->user()->account_id;

        $leaveApplication = LeaveApplication::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if (!in_array($leaveApplication->status, ['pending', 'approved'])) {
            return response()->json([
                'success' => false,
                'message' => "Cannot cancel leave application that is already {$leaveApplication->status}"
            ], 422);
        }

        DB::beginTransaction();

        try {
            $leaveApplication->update([
                'status' => 'cancelled'
            ]);

            AuditLog::log(
                $accountId,
                auth()->id(),
                'cancelled',
                $leaveApplication,
                "Cancelled leave application for {$leaveApplication->employee->full_name}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Leave application cancelled successfully'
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
     * Get leave balance for an employee.
     */
    public function getBalance(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id'
        ]);

        $leaveType = LeaveType::find($request->leave_type_id);
        $currentYear = Carbon::now()->year;

        $usedDays = LeaveApplication::where('account_id', $accountId)
            ->where('employee_id', $request->employee_id)
            ->where('leave_type_id', $request->leave_type_id)
            ->whereYear('start_date', $currentYear)
            ->whereIn('status', ['approved', 'pending'])
            ->sum('days_applied');

        $availableDays = $leaveType->days_per_year - $usedDays;

        return response()->json([
            'success' => true,
            'data' => [
                'total_days' => $leaveType->days_per_year,
                'used_days' => $usedDays,
                'available_days' => $availableDays,
                'carry_forward' => $leaveType->carry_forward,
                'max_carry_forward' => $leaveType->max_carry_forward
            ]
        ]);
    }
}
