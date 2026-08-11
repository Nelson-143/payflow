<?php
// app/Http/Controllers/SalaryAdvanceController.php

namespace App\Http\Controllers;

use App\Models\SalaryAdvance;
use App\Models\Employee;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SalaryAdvanceController extends Controller
{
    /**
     * Display a listing of salary advances.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = SalaryAdvance::with(['employee', 'approver'])
            ->where('account_id', $accountId);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('date_from')) {
            $query->where('request_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('request_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $advances = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('perPage', 15));

        // Get statistics
        $stats = [
            'pending' => SalaryAdvance::where('account_id', $accountId)->where('status', 'pending')->count(),
            'approved' => SalaryAdvance::where('account_id', $accountId)->where('status', 'approved')->count(),
            'disbursed' => SalaryAdvance::where('account_id', $accountId)->where('status', 'disbursed')->count(),
            'completed' => SalaryAdvance::where('account_id', $accountId)->where('status', 'completed')->count(),
            'total_amount' => SalaryAdvance::where('account_id', $accountId)->whereIn('status', ['approved', 'disbursed'])->sum('amount'),
        ];

        // Get employees for filter
        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get(['id', 'uuid', 'first_name', 'last_name', 'employee_code']);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('salary-advances.partials.table', compact('advances', 'stats'))->render(),
                'pagination' => (string) $advances->links(),
                'from' => $advances->firstItem(),
                'to' => $advances->lastItem(),
                'total' => $advances->total()
            ]);
        }

        return view('salary-advances.index', compact('advances', 'employees', 'stats'));
    }

    /**
     * Show form to create salary advance.
     */
    public function create()
    {
        $accountId = auth()->user()->account_id;

        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get(['id', 'uuid', 'first_name', 'last_name', 'employee_code']);

        return view('salary-advances.create', compact('employees'));
    }

    /**
     * Store a new salary advance request.
     */
    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric|min:1000',
            'reason' => 'required|string|min:10',
            'status' => 'nullable|in:pending,approved,disbursed'
        ]);

        $employee = Employee::findOrFail($request->employee_id);

        // Get max advance percentage from company settings (default 50%)
        $maxPercentage = 50; // This should come from company settings
        $maxAmount = ($employee->basic_salary * $maxPercentage) / 100;

        if ($request->amount > $maxAmount) {
            return response()->json([
                'success' => false,
                'message' => "Salary advance cannot exceed {$maxPercentage}% of basic salary. Maximum: " . number_format($maxAmount, 2)
            ], 422);
        }

        // Check if employee has any pending or approved advances
        $hasActiveAdvance = SalaryAdvance::where('account_id', $accountId)
            ->where('employee_id', $request->employee_id)
            ->whereIn('status', ['pending', 'approved', 'disbursed'])
            ->exists();

        if ($hasActiveAdvance) {
            return response()->json([
                'success' => false,
                'message' => 'Employee already has an active salary advance. Please complete the existing one first.'
            ], 422);
        }

        DB::beginTransaction();

        try {
            $advance = SalaryAdvance::create([
                'uuid' => Str::uuid(),
                'account_id' => $accountId,
                'employee_id' => $request->employee_id,
                'amount' => $request->amount,
                'reason' => $request->reason,
                'request_date' => now(),
                'status' => $request->status ?? 'pending'
            ]);

            if (in_array($request->status, ['approved', 'disbursed'])) {
                $advance->approve(auth()->id());
            }

            if ($request->status === 'disbursed') {
                $advance->disburse();
            }

            AuditLog::log(
                $accountId,
                auth()->id(),
                'created',
                $advance,
                "Created salary advance for {$employee->full_name} of amount {$advance->amount}"
            );

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Salary advance request created successfully',
                    'advance' => $advance
                ]);
            }

            return redirect()
                ->route('salary-advances.index')
                ->with('success', 'Salary advance request created successfully');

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
     * Display the specified salary advance.
     */
    public function show($uuid)
    {
        $accountId = auth()->user()->account_id;

        $advance = SalaryAdvance::with(['employee', 'approver', 'payroll'])
            ->where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('salary-advances.show', compact('advance'));
    }

    /**
     * Approve salary advance request.
     */
    public function approve($uuid)
    {
        $accountId = auth()->user()->account_id;

        $advance = SalaryAdvance::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($advance->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => "Cannot approve advance that is already {$advance->status}"
            ], 422);
        }

        DB::beginTransaction();

        try {
            $advance->approve(auth()->id());

            AuditLog::log(
                $accountId,
                auth()->id(),
                'approved',
                $advance,
                "Approved salary advance for {$advance->employee->full_name} of amount {$advance->amount}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Salary advance approved successfully'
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
     * Disburse salary advance (give money to employee).
     */
    public function disburse($uuid)
    {
        $accountId = auth()->user()->account_id;

        $advance = SalaryAdvance::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($advance->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => "Cannot disburse advance that is {$advance->status}. It must be approved first."
            ], 422);
        }

        DB::beginTransaction();

        try {
            $advance->disburse();

            AuditLog::log(
                $accountId,
                auth()->id(),
                'disbursed',
                $advance,
                "Disbursed salary advance for {$advance->employee->full_name} of amount {$advance->amount}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Salary advance disbursed successfully. This amount will be deducted from next payroll.'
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
     * Reject salary advance request.
     */
    public function reject(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'rejection_reason' => 'required|string|min:10'
        ]);

        $advance = SalaryAdvance::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($advance->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => "Cannot reject advance that is already {$advance->status}"
            ], 422);
        }

        DB::beginTransaction();

        try {
            $advance->reject(auth()->id(), $request->rejection_reason);

            AuditLog::log(
                $accountId,
                auth()->id(),
                'rejected',
                $advance,
                "Rejected salary advance for {$advance->employee->full_name} - Reason: {$request->rejection_reason}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Salary advance rejected successfully'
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
     * Cancel salary advance.
     */
    public function cancel($uuid)
    {
        $accountId = auth()->user()->account_id;

        $advance = SalaryAdvance::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if (!in_array($advance->status, ['pending', 'approved'])) {
            return response()->json([
                'success' => false,
                'message' => "Cannot cancel advance that is already {$advance->status}"
            ], 422);
        }

        DB::beginTransaction();

        try {
            $advance->update(['status' => 'cancelled']);

            AuditLog::log(
                $accountId,
                auth()->id(),
                'cancelled',
                $advance,
                "Cancelled salary advance for {$advance->employee->full_name}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Salary advance cancelled successfully'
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
     * Get maximum advance amount for an employee (AJAX).
     */
    public function getMaxAmount($employeeUuid)
    {
        $accountId = auth()->user()->account_id;

        $employee = Employee::where('account_id', $accountId)
            ->where('uuid', $employeeUuid)
            ->firstOrFail();

        // Get max percentage from company settings (default 50%)
        $maxPercentage = 50; // This should come from company settings
        $maxAmount = ($employee->basic_salary * $maxPercentage) / 100;

        // Check if employee has any active advance
        $hasActiveAdvance = SalaryAdvance::where('account_id', $accountId)
            ->where('employee_id', $employee->id)
            ->whereIn('status', ['pending', 'approved', 'disbursed'])
            ->exists();

        return response()->json([
            'success' => true,
            'data' => [
                'max_amount' => $maxAmount,
                'basic_salary' => $employee->basic_salary,
                'max_percentage' => $maxPercentage,
                'has_active_advance' => $hasActiveAdvance
            ]
        ]);
    }
}
