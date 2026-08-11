<?php
// app/Http/Controllers/LoanController.php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanType;
use App\Models\Employee;
use App\Models\Deduction;
use App\Models\EmployeeDeduction;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanController extends Controller
{
    /**
     * Display a listing of loans.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $query = Loan::with(['employee', 'loanType', 'approver'])
            ->where('account_id', $accountId);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('loan_type_id')) {
            $query->where('loan_type_id', $request->loan_type_id);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $loans = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('perPage', 15));

        // Get statistics
        $stats = [
            'pending' => Loan::where('account_id', $accountId)->where('status', 'pending')->count(),
            'approved' => Loan::where('account_id', $accountId)->where('status', 'approved')->count(),
            'disbursed' => Loan::where('account_id', $accountId)->where('status', 'disbursed')->count(),
            'completed' => Loan::where('account_id', $accountId)->where('status', 'completed')->count(),
            'total_amount' => Loan::where('account_id', $accountId)->whereIn('status', ['approved', 'disbursed'])->sum('amount'),
            'total_repayable' => Loan::where('account_id', $accountId)->whereIn('status', ['approved', 'disbursed'])->sum('total_repayable'),
            'total_outstanding' => Loan::where('account_id', $accountId)->whereIn('status', ['approved', 'disbursed'])->sum('remaining_balance'),
        ];

        // Get filter data
        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get(['id', 'uuid', 'first_name', 'last_name', 'employee_code']);

        $loanTypes = LoanType::where('account_id', $accountId)
            ->active()
            ->orderBy('name')
            ->get(['id', 'uuid', 'name']);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('loans.partials.table', compact('loans', 'stats'))->render(),
                'pagination' => (string) $loans->links(),
                'from' => $loans->firstItem(),
                'to' => $loans->lastItem(),
                'total' => $loans->total()
            ]);
        }

        return view('loans.index', compact('loans', 'employees', 'loanTypes', 'stats'));
    }

    /**
     * Show the form for creating a new loan.
     */
    public function create()
    {
        $accountId = auth()->user()->account_id;

        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get(['id', 'uuid', 'first_name', 'last_name', 'employee_code', 'basic_salary']);

        $loanTypes = LoanType::where('account_id', $accountId)
            ->active()
            ->orderBy('name')
            ->get(['id', 'uuid', 'name', 'terms_config', 'deduction_id']);

        return view('loans.create', compact('employees', 'loanTypes'));
    }

    /**
     * Store a newly created loan.
     */
    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'loan_type_id' => 'required|exists:loan_types,id',
            'amount' => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'repayment_period' => 'required|integer|min:1|max:60',
            'purpose' => 'nullable|string',
            'status' => 'nullable|in:pending,approved,disbursed'
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $loanType = LoanType::findOrFail($request->loan_type_id);

        // Validate amount against loan type limits
        $maxAmount = $loanType->getMaxAmount($employee->basic_salary);
        if ($request->amount > $maxAmount) {
            return response()->json([
                'success' => false,
                'message' => "Maximum loan amount for {$loanType->name} is " . number_format($maxAmount, 2)
            ], 422);
        }

        // Calculate total repayable and monthly installment
        $interest = ($request->amount * $request->interest_rate / 100);
        $totalRepayable = $request->amount + $interest;
        $monthlyInstallment = round($totalRepayable / $request->repayment_period, 2);

        DB::beginTransaction();

        try {
            $loan = Loan::create([
                'uuid' => Str::uuid(),
                'account_id' => $accountId,
                'employee_id' => $request->employee_id,
                'loan_type_id' => $request->loan_type_id,
                'amount' => $request->amount,
                'interest_rate' => $request->interest_rate,
                'total_repayable' => $totalRepayable,
                'monthly_installment' => $monthlyInstallment,
                'repayment_period' => $request->repayment_period,
                'remaining_balance' => $totalRepayable,
                'purpose' => $request->purpose,
                'application_date' => now(),
                'status' => $request->status ?? 'pending'
            ]);

            // If status is approved or disbursed, set approval details
            if (in_array($request->status, ['approved', 'disbursed'])) {
                $loan->update([
                    'approved_by' => auth()->id(),
                    'approval_date' => now()
                ]);
            }

            // If status is disbursed, set disbursement date
            if ($request->status === 'disbursed') {
                $loan->update([
                    'disbursement_date' => now()
                ]);

                // Create employee deduction record for this loan
                $this->createLoanDeduction($loan);
            }

            // Log the action
            AuditLog::log(
                $accountId,
                auth()->id(),
                'created',
                $loan,
                "Created {$loanType->name} loan for {$employee->full_name} of amount {$loan->amount}"
            );

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Loan application created successfully',
                    'loan' => $loan
                ]);
            }

            return redirect()
                ->route('loans.index')
                ->with('success', 'Loan application created successfully');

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
     * Create employee deduction record for the loan.
     */
    private function createLoanDeduction($loan)
    {
        $loanType = $loan->loanType;

        EmployeeDeduction::create([
            'employee_id' => $loan->employee_id,
            'deduction_id' => $loanType->deduction_id,
            'custom_calculation_config' => [
                'type' => 'fixed',
                'value' => $loan->monthly_installment
            ],
            'total_amount' => $loan->total_repayable,
            'remaining_balance' => $loan->total_repayable,
            'effective_from' => now()->addMonth()->startOfMonth(),
            'is_active' => true
        ]);
    }

    /**
     * Display the specified loan.
     */
    public function show($uuid)
    {
        $accountId = auth()->user()->account_id;

        $loan = Loan::with(['employee', 'loanType', 'approver'])
            ->where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        // Calculate repayment progress
        $totalPaid = $loan->total_repayable - $loan->remaining_balance;
        $paidPercentage = ($totalPaid / $loan->total_repayable) * 100;

        return view('loans.show', compact('loan', 'totalPaid', 'paidPercentage'));
    }

    /**
     * Show the form for editing a loan.
     */
    public function edit($uuid)
    {
        $accountId = auth()->user()->account_id;

        $loan = Loan::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        // Don't allow editing if already disbursed or completed
        if (in_array($loan->status, ['disbursed', 'completed', 'defaulted'])) {
            return redirect()
                ->route('loans.index')
                ->with('error', "Cannot edit a {$loan->status} loan");
        }

        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get(['id', 'uuid', 'first_name', 'last_name', 'employee_code', 'basic_salary']);

        $loanTypes = LoanType::where('account_id', $accountId)
            ->active()
            ->orderBy('name')
            ->get(['id', 'uuid', 'name', 'terms_config']);

        return view('loans.edit', compact('loan', 'employees', 'loanTypes'));
    }

    /**
     * Update the specified loan.
     */
    public function update(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $loan = Loan::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if (in_array($loan->status, ['disbursed', 'completed', 'defaulted'])) {
            return response()->json([
                'success' => false,
                'message' => "Cannot edit a {$loan->status} loan"
            ], 422);
        }

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'loan_type_id' => 'required|exists:loan_types,id',
            'amount' => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'repayment_period' => 'required|integer|min:1|max:60',
            'purpose' => 'nullable|string'
        ]);

        $employee = Employee::findOrFail($request->employee_id);

        // Validate amount against loan type limits
        $loanType = LoanType::findOrFail($request->loan_type_id);
        $maxAmount = $loanType->getMaxAmount($employee->basic_salary);
        if ($request->amount > $maxAmount) {
            return response()->json([
                'success' => false,
                'message' => "Maximum loan amount for {$loanType->name} is " . number_format($maxAmount, 2)
            ], 422);
        }

        // Calculate total repayable and monthly installment
        $interest = ($request->amount * $request->interest_rate / 100);
        $totalRepayable = $request->amount + $interest;
        $monthlyInstallment = round($totalRepayable / $request->repayment_period, 2);

        DB::beginTransaction();

        try {
            $loan->update([
                'employee_id' => $request->employee_id,
                'loan_type_id' => $request->loan_type_id,
                'amount' => $request->amount,
                'interest_rate' => $request->interest_rate,
                'total_repayable' => $totalRepayable,
                'monthly_installment' => $monthlyInstallment,
                'repayment_period' => $request->repayment_period,
                'remaining_balance' => $totalRepayable,
                'purpose' => $request->purpose
            ]);

            // If loan was already disbursed, update the deduction
            if ($loan->status === 'disbursed') {
                $employeeDeduction = EmployeeDeduction::where('employee_id', $loan->employee_id)
                    ->where('deduction_id', $loanType->deduction_id)
                    ->where('is_active', true)
                    ->first();

                if ($employeeDeduction) {
                    $employeeDeduction->update([
                        'custom_calculation_config' => [
                            'type' => 'fixed',
                            'value' => $monthlyInstallment
                        ],
                        'total_amount' => $totalRepayable,
                        'remaining_balance' => $totalRepayable
                    ]);
                }
            }

            AuditLog::log(
                $accountId,
                auth()->id(),
                'updated',
                $loan,
                "Updated loan for {$employee->full_name}"
            );

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Loan updated successfully'
                ]);
            }

            return redirect()
                ->route('loans.show', $loan->uuid)
                ->with('success', 'Loan updated successfully');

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
     * Approve a loan application.
     */
    public function approve($uuid)
    {
        $accountId = auth()->user()->account_id;

        $loan = Loan::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($loan->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => "Cannot approve loan that is already {$loan->status}"
            ], 422);
        }

        DB::beginTransaction();

        try {
            $loan->markAsApproved(auth()->id());

            AuditLog::log(
                $accountId,
                auth()->id(),
                'approved',
                $loan,
                "Approved loan for {$loan->employee->full_name} of amount {$loan->amount}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Loan approved successfully'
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
     * Disburse a loan.
     */
    public function disburse($uuid)
    {
        $accountId = auth()->user()->account_id;

        $loan = Loan::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($loan->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => "Cannot disburse loan that is {$loan->status}. It must be approved first."
            ], 422);
        }

        DB::beginTransaction();

        try {
            $loan->markAsDisbursed();

            // Create employee deduction record for this loan
            $this->createLoanDeduction($loan);

            AuditLog::log(
                $accountId,
                auth()->id(),
                'disbursed',
                $loan,
                "Disbursed loan for {$loan->employee->full_name} of amount {$loan->amount}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Loan disbursed successfully. Monthly deductions will start next month.'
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
     * Delete a loan (only if not disbursed).
     */
    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;

        $loan = Loan::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if (in_array($loan->status, ['disbursed', 'completed'])) {
            return response()->json([
                'success' => false,
                'message' => "Cannot delete a {$loan->status} loan"
            ], 422);
        }

        DB::beginTransaction();

        try {
            $employeeInfo = $loan->employee->full_name;

            $loan->delete();

            AuditLog::log(
                $accountId,
                auth()->id(),
                'deleted',
                $loan,
                "Deleted loan application for {$employeeInfo}"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Loan deleted successfully'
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
     * Get loan summary for an employee (API endpoint).
     */
    public function getEmployeeLoans($employeeUuid)
    {
        $accountId = auth()->user()->account_id;
        $employee = Employee::where('account_id', $accountId)->where('uuid', $employeeUuid)->firstOrFail();

        $loans = Loan::where('account_id', $accountId)
            ->where('employee_id', $employee->id)
            ->whereIn('status', ['approved', 'disbursed'])
            ->get();

        $totalOutstanding = $loans->sum('remaining_balance');
        $totalLoanAmount = $loans->sum('amount');
        $monthlyDeduction = $loans->sum('monthly_installment');

        return response()->json([
            'success' => true,
            'data' => [
                'active_loans' => $loans->count(),
                'total_loan_amount' => $totalLoanAmount,
                'total_outstanding' => $totalOutstanding,
                'monthly_deduction' => $monthlyDeduction,
                'loans' => $loans->map(function($loan) {
                    return [
                        'id' => $loan->uuid,
                        'type' => $loan->loanType->name,
                        'amount' => $loan->amount,
                        'remaining' => $loan->remaining_balance,
                        'monthly' => $loan->monthly_installment,
                        'status' => $loan->status
                    ];
                })
            ]
        ]);
    }
}
