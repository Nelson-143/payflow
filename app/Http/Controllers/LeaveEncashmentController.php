<?php
// app/Http/Controllers/LeaveEncashmentController.php

namespace App\Http\Controllers;

use App\Models\LeaveEncashment;
use App\Models\LeaveType;
use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LeaveEncashmentController extends Controller
{
    /**
     * Display a listing of leave encashments.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = LeaveEncashment::with(['employee', 'leaveType', 'approver'])
            ->where('account_id', $accountId);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        $encashments = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('perPage', 15));

        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get(['id', 'uuid', 'first_name', 'last_name', 'employee_code']);

        $stats = [
            'pending' => LeaveEncashment::where('account_id', $accountId)->where('status', 'pending')->count(),
            'approved' => LeaveEncashment::where('account_id', $accountId)->where('status', 'approved')->count(),
            'paid' => LeaveEncashment::where('account_id', $accountId)->where('status', 'paid')->count(),
            'total_amount' => LeaveEncashment::where('account_id', $accountId)->whereIn('status', ['approved', 'paid'])->sum('amount'),
        ];

        if ($request->ajax()) {
            return response()->json([
                'html' => view('leave-encashments.partials.table', compact('encashments', 'stats'))->render(),
                'pagination' => (string) $encashments->links(),
                'from' => $encashments->firstItem(),
                'to' => $encashments->lastItem(),
                'total' => $encashments->total()
            ]);
        }

        return view('leave-encashments.index', compact('encashments', 'employees', 'stats'));
    }

    /**
     * Show form to create encashment request.
     */
    public function create()
    {
        $accountId = auth()->user()->account_id;

        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get(['id', 'uuid', 'first_name', 'last_name', 'employee_code']);

        return view('leave-encashments.create', compact('employees'));
    }

    /**
     * Get available leave types for encashment for an employee.
     */
    public function getAvailableLeaveTypes(Request $request)
    {
        $accountId = auth()->user()->account_id;
        $employeeId = $request->employee_id;
        $year = $request->year ?? Carbon::now()->year;

        $employee = Employee::where('account_id', $accountId)->findOrFail($employeeId);

        $leaveTypes = LeaveType::where('account_id', $accountId)
            ->where('allow_encashment', true)
            ->get();

        $availableLeaves = [];

        foreach ($leaveTypes as $leaveType) {
            $balance = LeaveBalance::where('employee_id', $employeeId)
                ->where('leave_type_id', $leaveType->id)
                ->where('year', $year)
                ->first();

            $remainingDays = $balance ? $balance->remaining_days : 0;

            if ($remainingDays > 0 && $leaveType->canEncash($remainingDays)) {
                $availableLeaves[] = [
                    'id' => $leaveType->id,
                    'name' => $leaveType->name,
                    'remaining_days' => $remainingDays,
                    'max_encashable' => $leaveType->max_encashable_days ?? $remainingDays,
                    'rate' => $leaveType->encashment_rate,
                    'daily_salary' => $employee->basic_salary / 30, // Approximate daily rate
                    'estimated_amount' => $leaveType->calculateEncashmentAmount(
                        min($remainingDays, $leaveType->max_encashable_days ?? $remainingDays),
                        $employee->basic_salary / 30
                    )
                ];
            }
        }

        return response()->json($availableLeaves);
    }

    /**
     * Store a new encashment request.
     */
    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'days_encashed' => 'required|integer|min:1',
            'encashment_reason' => 'required|in:end_of_year,termination,other',
            'remarks' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            $employee = Employee::where('account_id', $accountId)->findOrFail($request->employee_id);
            $leaveType = LeaveType::where('account_id', $accountId)->findOrFail($request->leave_type_id);

            // Check if encashment is allowed
            if (!$leaveType->allow_encashment) {
                return response()->json([
                    'success' => false,
                    'message' => 'This leave type does not allow encashment'
                ], 422);
            }

            // Check leave balance
            $year = Carbon::now()->year;
            $balance = LeaveBalance::where('employee_id', $request->employee_id)
                ->where('leave_type_id', $request->leave_type_id)
                ->where('year', $year)
                ->first();

            $remainingDays = $balance ? $balance->remaining_days : 0;

            if ($request->days_encashed > $remainingDays) {
                return response()->json([
                    'success' => false,
                    'message' => "Insufficient leave balance. Only {$remainingDays} days available."
                ], 422);
            }

            // Check max encashable days
            if ($leaveType->max_encashable_days && $request->days_encashed > $leaveType->max_encashable_days) {
                return response()->json([
                    'success' => false,
                    'message' => "Maximum encashable days is {$leaveType->max_encashable_days}"
                ], 422);
            }

            // Calculate amount
            $dailySalary = $employee->basic_salary / 30;
            $amount = $leaveType->calculateEncashmentAmount($request->days_encashed, $dailySalary);

            // Create encashment request
            $encashment = LeaveEncashment::create([
                'uuid' => Str::uuid(),
                'account_id' => $accountId,
                'employee_id' => $request->employee_id,
                'leave_type_id' => $request->leave_type_id,
                'days_encashed' => $request->days_encashed,
                'amount' => $amount,
                'encashment_date' => now(),
                'encashment_reason' => $request->encashment_reason,
                'remarks' => $request->remarks,
                'status' => $leaveType->encashment_requires_approval ? 'pending' : 'approved'
            ]);

            // If auto-approved, deduct from balance
            if (!$leaveType->encashment_requires_approval) {
                $balance->update([
                    'used_days' => $balance->used_days + $request->days_encashed,
                    'remaining_days' => $balance->remaining_days - $request->days_encashed
                ]);

                $encashment->update([
                    'approved_by' => auth()->id(),
                    'approved_at' => now()
                ]);
            }

            AuditLog::log(
                $accountId,
                auth()->id(),
                'created',
                $encashment,
                "Created leave encashment request for {$employee->full_name}: {$request->days_encashed} days of {$leaveType->name}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Leave encashment request created successfully',
                'encashment' => $encashment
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
     * Approve encashment request.
     */
    public function approve(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $encashment = LeaveEncashment::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($encashment->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => "Cannot approve encashment that is already {$encashment->status}"
            ], 422);
        }

        DB::beginTransaction();

        try {
            // Update leave balance
            $year = Carbon::parse($encashment->encashment_date)->year;
            $balance = LeaveBalance::where('employee_id', $encashment->employee_id)
                ->where('leave_type_id', $encashment->leave_type_id)
                ->where('year', $year)
                ->first();

            if ($balance) {
                $balance->update([
                    'used_days' => $balance->used_days + $encashment->days_encashed,
                    'remaining_days' => $balance->remaining_days - $encashment->days_encashed
                ]);
            }

            $encashment->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now()
            ]);

            AuditLog::log(
                $accountId,
                auth()->id(),
                'approved',
                $encashment,
                "Approved leave encashment for {$encashment->employee->full_name}: {$encashment->days_encashed} days"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Encashment request approved successfully'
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
     * Mark encashment as paid (through payroll).
     */
    public function markAsPaid(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $encashment = LeaveEncashment::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($encashment->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => "Cannot mark as paid encashment that is {$encashment->status}"
            ], 422);
        }

        $request->validate([
            'payroll_id' => 'required|exists:payrolls,id'
        ]);

        DB::beginTransaction();

        try {
            $encashment->update([
                'status' => 'paid',
                'payroll_id' => $request->payroll_id
            ]);

            AuditLog::log(
                $accountId,
                auth()->id(),
                'paid',
                $encashment,
                "Marked leave encashment as paid for {$encashment->employee->full_name}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Encashment marked as paid successfully'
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
     * Reject encashment request.
     */
    public function reject(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'rejection_reason' => 'required|string|min:10'
        ]);

        $encashment = LeaveEncashment::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($encashment->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => "Cannot reject encashment that is already {$encashment->status}"
            ], 422);
        }

        DB::beginTransaction();

        try {
            $encashment->update([
                'status' => 'rejected',
                'approved_by' => auth()->id(),
                'rejection_reason' => $request->rejection_reason
            ]);

            AuditLog::log(
                $accountId,
                auth()->id(),
                'rejected',
                $encashment,
                "Rejected leave encashment for {$encashment->employee->full_name}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Encashment request rejected successfully'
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
