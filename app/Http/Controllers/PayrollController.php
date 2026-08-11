<?php
// app/Http/Controllers/PayrollController.php

namespace App\Http\Controllers;

use App\Models\PayrollRun;
use App\Models\Employee;
use App\Models\EmployeePayroll;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Position;
use App\Services\PayrollEngine;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollController extends Controller
{
    /**
     * Display payroll runs list
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $payrollRuns = PayrollRun::with(['processor', 'approver'])
            ->where('account_id', $accountId)
            ->orderBy('payroll_month', 'desc')
            ->orderBy('period_start', 'desc')
            ->paginate(min(max((int) $request->get('perPage', 15), 10), 100));

        return view('payroll.index', compact('payrollRuns'));
    }

    /**
     * Show form to create new payroll run
     */
    public function create(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $employeeQuery = Employee::where('account_id', $accountId)
            ->whereIn('employment_status', ['active', 'terminated'])
            ->with(['branch', 'department', 'position'])
            ->orderByRaw("CASE WHEN employment_status = 'active' THEN 0 ELSE 1 END")
            ->orderBy('first_name')
            ->orderBy('last_name');

        if ($request->filled('branch_id')) {
            $employeeQuery->where('branch_id', $request->branch_id);
        }

        if ($request->filled('department_id')) {
            $employeeQuery->where('department_id', $request->department_id);
        }

        if ($request->filled('position_id')) {
            $employeeQuery->where('position_id', $request->position_id);
        }

        $employeeList = $employeeQuery->get();
        $employees = $employeeList->count();
        $branches = Branch::where('account_id', $accountId)->orderBy('name')->get();
        $departments = Department::where('account_id', $accountId)->orderBy('name')->get();
        $positions = Position::where('account_id', $accountId)->orderBy('title')->get();

        return view('payroll.create', compact('employees', 'employeeList', 'branches', 'departments', 'positions'));
    }

    /**
     * Store new payroll run and process
     */
    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'payroll_month' => 'required|date',
            'period_start' => 'nullable|date',
            'period_end' => 'nullable|date|after_or_equal:period_start',
            'payment_date' => 'required|date',
            'payroll_type' => ['required', Rule::in(['regular', 'off_cycle', 'final_settlement'])],
            'payroll_reason' => 'nullable|string|max:1000',
            'branch_id' => ['nullable', Rule::exists('branches', 'id')->where('account_id', $accountId)],
            'department_id' => ['nullable', Rule::exists('departments', 'id')->where('account_id', $accountId)],
            'position_id' => ['nullable', Rule::exists('positions', 'id')->where('account_id', $accountId)],
            'employee_ids' => 'nullable|array',
            'employee_ids.*' => ['integer', Rule::exists('employees', 'id')->where('account_id', $accountId)],
            'excluded_employee_ids' => 'nullable|array',
            'excluded_employee_ids.*' => ['integer', Rule::exists('employees', 'id')->where('account_id', $accountId)],
        ]);

        $payrollMonth = Carbon::parse($request->payroll_month)->startOfMonth();
        $payrollType = $request->input('payroll_type', 'regular');
        $periodStart = $request->filled('period_start')
            ? Carbon::parse($request->period_start)->startOfDay()
            : $payrollMonth->copy()->startOfMonth();
        $periodEnd = $request->filled('period_end')
            ? Carbon::parse($request->period_end)->startOfDay()
            : $payrollMonth->copy()->endOfMonth();
        $paymentDate = Carbon::parse($request->payment_date)->startOfDay();

        if ($paymentDate->lt($periodEnd)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Payment date must be on or after the pay period end date.');
        }

        $selectedEmployeeIds = collect($request->input('employee_ids', []))->map(fn ($id) => (int) $id)->filter()->values()->all();
        $excludedEmployeeIds = collect($request->input('excluded_employee_ids', []))->map(fn ($id) => (int) $id)->filter()->values()->all();
        $effectiveEmployeeIds = array_values(array_diff($selectedEmployeeIds, $excludedEmployeeIds));

        if ($payrollType === 'final_settlement' && count($effectiveEmployeeIds) !== 1) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Final settlement payroll must have exactly one selected employee.');
        }

        // A company can run multiple payrolls in one month, but each account
        // can only have one active run for the same exact pay period.
        $existing = PayrollRun::where('account_id', $accountId)
            ->whereDate('period_start', $periodStart)
            ->whereDate('period_end', $periodEnd)
            ->first();

        if ($existing && $existing->status !== 'cancelled') {
            return redirect()
                ->route('payroll.show', $existing->uuid)
                ->with('warning', 'Payroll for this pay period already exists.');
        }

        if ($existing) {
            $existing->employeePayrolls()->delete();
            $existing->update([
                'payroll_month' => $payrollMonth,
                'name' => $this->buildRunName($payrollMonth, $periodStart, $periodEnd, $payrollType),
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
                'payment_date' => $paymentDate,
                'run_mode' => 'manual',
                'payroll_type' => $payrollType,
                'status' => 'processing',
                'total_gross' => 0,
                'total_deductions' => 0,
                'total_net' => 0,
                'total_employer_cost' => 0,
                'employee_count' => 0,
                'processed_by' => auth()->id(),
                'approved_by' => null,
                'approved_at' => null,
                'paid_at' => null,
                'payroll_reason' => $request->payroll_reason,
            ]);
            $payrollRun = $existing;
        } else {
            $payrollRun = PayrollRun::create([
                'uuid' => Str::uuid(),
                'account_id' => $accountId,
                'payroll_month' => $payrollMonth,
                'name' => $this->buildRunName($payrollMonth, $periodStart, $periodEnd, $payrollType),
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
                'payment_date' => $paymentDate,
                'run_mode' => 'manual',
                'payroll_type' => $payrollType,
                'status' => 'processing',
                'processed_by' => auth()->id(),
                'payroll_reason' => $request->payroll_reason
            ]);
        }

        $runOptions = [
            'branch_id' => $request->branch_id,
            'department_id' => $request->department_id,
            'position_id' => $request->position_id,
            'employee_ids' => $selectedEmployeeIds,
            'excluded_employee_ids' => $excludedEmployeeIds,
            'include_terminated' => in_array($payrollType, ['off_cycle', 'final_settlement'], true),
        ];

        $payrollRun->update([
            'notes' => $this->buildRunNotes($request, $selectedEmployeeIds, $excludedEmployeeIds)
        ]);

        $engine = new PayrollEngine($accountId, $payrollRun);
        $result = $engine->run($runOptions);

        if ($result['success']) {
            return redirect()
                ->route('payroll.show', $payrollRun->uuid)
                ->with('success', $result['message']);
        } else {
            return redirect()
                ->back()
                ->with('error', $result['message']);
        }
    }

    /**
     * Apply one-time review adjustments to an employee payroll row.
     */
    public function adjustEmployee(Request $request, $uuid, $employeePayrollId)
    {
        $accountId = auth()->user()->account_id;

        $payrollRun = PayrollRun::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if (in_array($payrollRun->status, ['approved', 'paid'])) {
            return redirect()->back()->with('error', 'Cannot adjust approved or paid payroll');
        }

        $data = $request->validate([
            'bonus_adjustment' => 'nullable|numeric|min:0',
            'deduction_adjustment' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        $employeePayroll = EmployeePayroll::where('payroll_run_id', $payrollRun->id)
            ->where('id', $employeePayrollId)
            ->firstOrFail();

        $baseBonus = (float) $employeePayroll->bonus_amount;
        $baseDeductions = (float) $employeePayroll->total_deductions;
        $oldAdjustments = $employeePayroll->manual_adjustments ?? [];
        $oldBonus = (float) ($oldAdjustments['bonus'] ?? 0);
        $oldDeduction = (float) ($oldAdjustments['deduction'] ?? 0);
        $newBonus = (float) ($data['bonus_adjustment'] ?? 0);
        $newDeduction = (float) ($data['deduction_adjustment'] ?? 0);

        $employeePayroll->bonus_amount = $baseBonus - $oldBonus + $newBonus;
        $employeePayroll->total_deductions = $baseDeductions - $oldDeduction + $newDeduction;
        $employeePayroll->gross_salary = (float) $employeePayroll->basic_salary
            + (float) $employeePayroll->total_allowances
            + (float) $employeePayroll->overtime_amount
            + (float) $employeePayroll->bonus_amount;
        $employeePayroll->net_pay = (float) $employeePayroll->gross_salary - (float) $employeePayroll->total_deductions;
        $employeePayroll->manual_adjustments = [
            'bonus' => $newBonus,
            'deduction' => $newDeduction,
            'notes' => $data['notes'] ?? null,
            'adjusted_by' => auth()->id(),
            'adjusted_at' => now()->toDateTimeString(),
        ];
        $employeePayroll->notes = $data['notes'] ?? $employeePayroll->notes;
        $employeePayroll->save();

        $payrollRun->calculateTotals();

        return redirect()
            ->route('payroll.show', $payrollRun->uuid)
            ->with('success', 'Employee payroll adjustment saved');
    }

    /**
     * Show payroll run details
     */
    public function show($uuid)
    {
        $accountId = auth()->user()->account_id;

        $payrollRun = PayrollRun::with([
                'employeePayrolls.employee',
                'processor',
                'approver',
            ])
            ->where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('payroll.show', compact('payrollRun'));
    }

    /**
     * Approve payroll run
     */
    public function approve($uuid)
    {
        $accountId = auth()->user()->account_id;

        $payrollRun = PayrollRun::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($payrollRun->status !== 'ready') {
            return redirect()->back()->with('error', 'Payroll must be in ready status to approve');
        }

        $payrollRun->approve(auth()->id());

        return redirect()
            ->route('payroll.show', $payrollRun->uuid)
            ->with('success', 'Payroll approved successfully');
    }

    /**
     * Mark payroll as paid
     */
    public function markAsPaid($uuid)
    {
        $accountId = auth()->user()->account_id;

        $payrollRun = PayrollRun::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($payrollRun->status !== 'approved') {
            return redirect()->back()->with('error', 'Payroll must be approved first');
        }

        $payrollRun->markAsPaid();

        return redirect()
            ->route('payroll.show', $payrollRun->uuid)
            ->with('success', 'Payroll marked as paid');
    }

    /**
     * Process individual employee payroll
     */
    public function processIndividual(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;

        $payrollRun = PayrollRun::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if (in_array($payrollRun->status, ['approved', 'paid'])) {
            return redirect()->back()->with('error', 'Cannot re-process approved or paid payroll');
        }

        $request->validate([
            'employee_id' => ['required', Rule::exists('employees', 'id')->where('account_id', $accountId)]
        ]);

        $engine = new PayrollEngine($accountId, $payrollRun);
        $result = $engine->runForEmployee($request->employee_id);

        if ($result['success']) {
            return redirect()
                ->route('payroll.show', $payrollRun->uuid)
                ->with('success', $result['message']);
        } else {
            return redirect()
                ->back()
                ->with('error', $result['message']);
        }
    }

    /**
     * Delete payroll run
     */
    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;

        $payrollRun = PayrollRun::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if (in_array($payrollRun->status, ['approved', 'paid'])) {
            return redirect()->back()->with('error', 'Cannot delete approved or paid payroll');
        }

        $payrollRun->delete();

        return redirect()
            ->route('payroll.index')
            ->with('success', 'Payroll deleted successfully');
    }

    /**
     * Generate payslip PDF
     */
    public function generatePayslip($payrollUuid, $employeeUuid)
    {
        $accountId = auth()->user()->account_id;

        $payrollRun = PayrollRun::with(['processor', 'approver'])
            ->where('account_id', $accountId)
            ->where('uuid', $payrollUuid)
            ->firstOrFail();

        $employeePayroll = $payrollRun->employeePayrolls()
            ->whereHas('employee', function($q) use ($employeeUuid) {
                $q->where('uuid', $employeeUuid);
            })
            ->with([
                'employee.account',
                'employee.branch',
                'employee.department',
                'employee.position',
                'employee.bankDetails',
            ])
            ->firstOrFail();

        return view('payroll.payslip', compact('payrollRun', 'employeePayroll'));
    }

    public function breakdown($employeePayrollId)
    {
        $accountId = auth()->user()->account_id;

        $employeePayroll = EmployeePayroll::where('id', $employeePayrollId)
            ->whereHas('payrollRun', fn ($query) => $query->where('account_id', $accountId))
            ->firstOrFail();

        return response()->json(array_merge(['success' => true], $employeePayroll->toArray()));
    }

    private function buildRunNotes(Request $request, array $selectedEmployeeIds, array $excludedEmployeeIds): ?string
    {
        $parts = [];

        if ($request->filled('branch_id')) {
            $parts[] = 'Branch filter: ' . $request->branch_id;
        }
        if ($request->filled('department_id')) {
            $parts[] = 'Department filter: ' . $request->department_id;
        }
        if ($request->filled('position_id')) {
            $parts[] = 'Position filter: ' . $request->position_id;
        }
        if ($selectedEmployeeIds) {
            $parts[] = 'Selected employees: ' . implode(',', $selectedEmployeeIds);
        }
        if ($excludedEmployeeIds) {
            $parts[] = 'Excluded employees: ' . implode(',', $excludedEmployeeIds);
        }

        return $parts ? implode(' | ', $parts) : null;
    }

    private function buildRunName(Carbon $payrollMonth, Carbon $periodStart, Carbon $periodEnd, string $payrollType = 'regular'): string
    {
        $monthLabel = $payrollMonth->format('F Y');
        $typeLabel = [
            'regular' => 'Payroll',
            'off_cycle' => 'Off-cycle Payroll',
            'final_settlement' => 'Final Settlement',
        ][$payrollType] ?? 'Payroll';

        if ($periodStart->isSameDay($payrollMonth->copy()->startOfMonth())
            && $periodEnd->isSameDay($payrollMonth->copy()->endOfMonth())) {
            return "{$typeLabel} - {$monthLabel}";
        }

        return sprintf(
            '%s - %s (%s - %s)',
            $typeLabel,
            $monthLabel,
            $periodStart->format('d M'),
            $periodEnd->format('d M Y')
        );
    }



    public function bulkPayslips(string $uuid)
    {
        $accountId = auth()->user()->account_id;

        $payrollRun = PayrollRun::with([
                'employeePayrolls.employee.account',
                'employeePayrolls.employee.branch',
                'employeePayrolls.employee.department',
                'employeePayrolls.employee.position',
                'employeePayrolls.employee.bankDetails',
                'processor',
                'approver',
            ])
            ->where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $payslips = $payrollRun->employeePayrolls->map(function ($employeePayroll) use ($payrollRun) {
            $payslip = new \stdClass();
            $payslip->employee = $employeePayroll->employee;
            $payslip->payrollRun = $payrollRun;
            $payslip->employeePayroll = $employeePayroll;
            $payslip->payslip_number = 'PS-' . $payrollRun->id . '-' . $employeePayroll->employee_id;
            $payslip->created_at = now();
            $payslip->template = (object) [
                'settings' => [
                    'primary_color' => '#1a2744',
                    'company_name' => $employeePayroll->employee->account->name ?? config('app.name', 'Company Name'),
                    'company_address' => $employeePayroll->employee->account->address ?? '',
                    'company_logo' => null,
                    'currency' => 'TZS',
                    'show_employer_contributions' => false,
                    'show_bank_details' => true,
                    'show_days_worked' => false,
                    'show_amount_in_words' => false,
                ],
            ];

            return $payslip;
        });

        $pdf = Pdf::loadView('payroll.bulk-payslips', compact('payrollRun', 'payslips'));

        return $pdf->stream("Payslips-{$payrollRun->name}.pdf");
    }


}
