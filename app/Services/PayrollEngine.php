<?php
// app/Services/PayrollEngine.php

namespace App\Services;

use App\Models\Employee;
use App\Models\PayrollRun;
use App\Models\EmployeePayroll;
use App\Models\Deduction;
use App\Models\Contribution;
use App\Models\LeaveApplication;
use App\Models\Loan;
use App\Models\SalaryAdvance;
use App\Models\OvertimeRequest;
use App\Models\Attendance;
use App\Models\EmployeeSalaryStructure;
use App\Models\Bonus;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PayrollEngine
{
    protected $activeDeductions;
    protected $activeContributions;
    protected $accountId;
    protected $payrollRun;
    protected $payrollDate;
    protected $payrollStart;
    protected $payrollEnd;
    protected $workingDaysInMonth;
    protected $standardHours;

    public function __construct($accountId, $payrollRun)
    {
        $this->accountId = $accountId;
        $this->payrollRun = $payrollRun;
        $payrollMonth = Carbon::parse($payrollRun->payroll_month);

        // Use custom period dates if provided, otherwise default to full month
        $this->payrollStart = $payrollRun->period_start ? Carbon::parse($payrollRun->period_start) : $payrollMonth->copy()->startOfMonth();
        $this->payrollEnd = $payrollRun->period_end ? Carbon::parse($payrollRun->period_end) : $payrollMonth->copy()->endOfMonth();

        // Effective-dated payroll setup should be evaluated at the end of the pay period.
        // payroll_month is stored as the first day of the month for grouping/uniqueness.
        $this->payrollDate = $this->payrollEnd->copy();

        $this->workingDaysInMonth = $this->calculateWorkingDays($this->payrollStart, $this->payrollEnd);

        // Get standard working hours from account settings
        $account = \App\Models\Account::find($accountId);
        $this->standardHours = $account->settings['standard_working_hours'] ?? 8;
    }

    /**
     * Run full payroll for all employees
     */
    public function run(array $options = [])
    {
        $employees = $this->getPayrollEmployees($options);

        if (! $employees->exists()) {
            $this->payrollRun->update(['status' => 'cancelled']);

            return [
                'success' => false,
                'message' => 'No active employees matched the payroll filters. Check employee status and selected filters.'
            ];
        }

        DB::beginTransaction();

        try {
            $processedCount = 0;
            $employees->chunkById(200, function ($chunk) use (&$processedCount) {
                foreach ($chunk as $employee) {
                    $this->processEmployee($employee);
                    $processedCount++;
                }
            });

            // Update totals
            $this->payrollRun->calculateTotals();
            $this->payrollRun->update(['status' => 'ready']);

            DB::commit();

            return [
                'success' => true,
                'message' => "Payroll processed successfully for {$processedCount} employees",
                'payroll_run' => $this->payrollRun
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            $this->payrollRun->update(['status' => 'cancelled']);

            return [
                'success' => false,
                'message' => \App\Support\UserError::message($e)
            ];
        }
    }

    /**
     * Run payroll for a selected group of employees.
     */
    public function runForEmployees(array $employeeIds)
    {
        return $this->run(['employee_ids' => $employeeIds]);
    }

    /**
     * Run payroll for a single employee
     */
    public function runForEmployee($employeeId)
    {
        $employee = Employee::where('account_id', $this->accountId)
            ->where('id', $employeeId)
            ->firstOrFail();

        DB::beginTransaction();

        try {
            // Delete existing payroll record for this run if exists
            EmployeePayroll::where('payroll_run_id', $this->payrollRun->id)
                ->where('employee_id', $employee->id)
                ->delete();

            $this->processEmployee($employee);

            // Update totals
            $this->payrollRun->calculateTotals();

            DB::commit();

            return [
                'success' => true,
                'message' => "Payroll processed successfully for {$employee->full_name}",
                'payroll_run' => $this->payrollRun
            ];

        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => \App\Support\UserError::message($e)
            ];
        }
    }

    /**
     * Process single employee
     */
    protected function processEmployee($employee)
    {
        // Check if employee has active salary structure
        $salaryStructure = $this->getEmployeeSalaryStructure($employee);
        if (!$salaryStructure) {
            throw new \Exception("No active salary structure for employee: {$employee->full_name}");
        }

        // Calculate pro-rata if new hire or termination
        $isProRata = false;
        $daysWorked = null;
        $basicSalary = $salaryStructure['basic_salary'];

        if ($this->isNewHire($employee)) {
            $daysWorked = $this->calculateDaysWorked($employee->hire_date, $this->payrollEnd);
            $basicSalary = $this->calculateProRata($basicSalary, $daysWorked);
            $isProRata = true;
        }

        if ($this->isTerminated($employee)) {
            $daysWorked = $this->calculateDaysWorked($this->payrollStart, $employee->termination_date);
            $basicSalary = $this->calculateProRata($basicSalary, $daysWorked);
            $isProRata = true;
        }

        // Calculate earnings
        $allowances = $salaryStructure['allowances'];
        $totalAllowances = array_sum($allowances);

        // Calculate overtime
        $overtimeAmount = $this->calculateOvertime($employee);

        // Get pending bonuses
        $bonusAmount = $this->getPendingBonuses($employee);

        // Calculate gross salary
        $grossSalary = $basicSalary + $totalAllowances + $overtimeAmount + $bonusAmount;

        // Calculate unpaid leave deduction
        $unpaidLeaveDays = $this->calculateUnpaidLeave($employee);
        $unpaidLeaveDeduction = $this->calculateUnpaidLeaveDeduction($basicSalary, $unpaidLeaveDays);

        // Calculate deductions (in priority order)
        $deductionsResult = $this->calculateDeductions($employee, $grossSalary, $basicSalary);

        // Calculate net salary
        $netSalary = $grossSalary - $deductionsResult['total'] - $unpaidLeaveDeduction;

        // Calculate employer contributions
        $employerContributions = $this->calculateEmployerContributions($employee, $grossSalary, $basicSalary);

        // Get attendance summary
        $attendanceSummary = $this->getAttendanceSummary($employee);

        // Create employee payroll record
        EmployeePayroll::create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'payroll_run_id' => $this->payrollRun->id,
            'employee_id' => $employee->id,
            'basic_salary' => $basicSalary,
            'total_allowances' => $totalAllowances,
            'overtime_amount' => $overtimeAmount,
            'bonus_amount' => $bonusAmount,
            'gross_salary' => $grossSalary,
            'deduction_breakdown' => $deductionsResult['breakdown'],
            'total_deductions' => $deductionsResult['total'],
            'paye_amount' => $deductionsResult['paye'] ?? 0,
            'nssf_amount' => $deductionsResult['nssf'] ?? 0,
            'loan_deductions' => $deductionsResult['loan'] ?? 0,
            'advance_deductions' => $deductionsResult['advance'] ?? 0,
            'net_pay' => $netSalary,
            'employer_contributions' => $employerContributions['breakdown'],
            'total_employer_cost' => $employerContributions['total'],
            'attendance_summary' => $attendanceSummary,
            'is_pro_rata' => $isProRata,
            'days_worked' => $daysWorked,
            'unpaid_leave_days' => $unpaidLeaveDays,
            'notes' => $unpaidLeaveDays > 0 ? "Unpaid leave: {$unpaidLeaveDays} days" : null
        ]);

        // Update loan balances
        $this->updateLoanBalances($employee, $deductionsResult['loan'] ?? 0);

        // Update advance balances
        $this->updateAdvanceBalances($employee, $deductionsResult['advance'] ?? 0);

        // Mark bonuses as processed
        $this->markBonusesProcessed($employee);

        return true;
    }

    /**
     * Resolve employees for a payroll run from batch options.
     */
    protected function getPayrollEmployees(array $options)
    {
        $query = Employee::where('account_id', $this->accountId)
            ->whereIn('employment_status', !empty($options['include_terminated'])
                ? ['active', 'terminated']
                : ['active']);

        if (!empty($options['branch_id'])) {
            $query->where('branch_id', $options['branch_id']);
        }

        if (!empty($options['department_id'])) {
            $query->where('department_id', $options['department_id']);
        }

        if (!empty($options['position_id'])) {
            $query->where('position_id', $options['position_id']);
        }

        if (!empty($options['employee_ids'])) {
            $query->whereIn('id', array_filter($options['employee_ids']));
        }

        if (!empty($options['excluded_employee_ids'])) {
            $query->whereNotIn('id', array_filter($options['excluded_employee_ids']));
        }

        // Return the builder so large payrolls are processed in bounded chunks.
        return $query->orderBy('id');
    }

    /**
     * Get employee salary structure for payroll period
     */
    protected function getEmployeeSalaryStructure($employee)
    {
        $structures = EmployeeSalaryStructure::where('employee_id', $employee->id)
            ->where('effective_from', '<=', $this->payrollDate)
            ->where(function($q) {
                $q->where('effective_to', '>=', $this->payrollDate)
                  ->orWhereNull('effective_to');
            })
            ->where('is_active', true)
            ->whereHas('salaryComponent', function ($query) {
                $query->where('account_id', $this->accountId)
                    ->where('is_active', true);
            })
            ->with('salaryComponent')
            ->get();

        $basicSalary = 0;
        $allowances = [];

        foreach ($structures as $structure) {
            $component = $structure->salaryComponent;
            if (!$component) {
                continue;
            }

            $amount = $structure->amount;

            if ($component->component_type === 'basic') {
                $basicSalary = $amount;
            } elseif ($component->component_type === 'allowance') {
                $allowances[$component->name] = $amount;
            }
        }

        if ($basicSalary == 0) {
            return null;
        }

        return [
            'basic_salary' => $basicSalary,
            'allowances' => $allowances
        ];
    }

    /**
     * Calculate deductions in priority order
     */
    protected function calculateDeductions($employee, $grossSalary, $basicSalary)
    {
        $deductions = $this->activeDeductions ??= Deduction::where('account_id', $this->accountId)
            ->where('is_active', true)
            ->where('effective_from', '<=', $this->payrollDate)
            ->where(function($q) {
                $q->where('effective_to', '>=', $this->payrollDate)
                  ->orWhereNull('effective_to');
            })
            ->orderBy('priority_order')
            ->get();

        $breakdown = [];
        $totalDeductions = 0;
        $taxableIncome = $grossSalary;
        $paye = 0;
        $nssf = 0;
        $loanDeductions = 0;
        $advanceDeductions = 0;

        foreach ($deductions as $deduction) {
            // Check if deduction applies to this employee
            if (!$this->deductionApplies($deduction, $employee)) {
                continue;
            }

            $amount = $this->calculateDeductionAmount($deduction, $employee, $taxableIncome, $grossSalary, $basicSalary);

            if ($amount > 0) {
                $breakdown[] = [
                    'name' => $deduction->name,
                    'code' => $deduction->code,
                    'category' => $deduction->category,
                    'amount' => $amount,
                    'calculation' => $this->getCalculationDescription($deduction)
                ];

                $totalDeductions += $amount;

                // Track specific deductions
                if (str_contains(strtolower($deduction->name), 'paye')) {
                    $paye = $amount;
                }
                if (str_contains(strtolower($deduction->name), 'nssf')) {
                    $nssf = $amount;
                }
                if ($deduction->category === 'loan') {
                    $loanDeductions += $amount;
                }
                if ($deduction->category === 'advance') {
                    $advanceDeductions += $amount;
                }

                // Update taxable income if deduction reduces it
                if ($deduction->reduces_taxable_income) {
                    $taxableIncome -= $amount;
                }
            }
        }

        return [
            'breakdown' => $breakdown,
            'total' => $totalDeductions,
            'paye' => $paye,
            'nssf' => $nssf,
            'loan' => $loanDeductions,
            'advance' => $advanceDeductions,
            'taxable_income' => $taxableIncome
        ];
    }

    /**
     * Calculate employer contributions
     */
    protected function calculateEmployerContributions($employee, $grossSalary, $basicSalary)
    {
        $contributions = $this->activeContributions ??= Contribution::where('account_id', $this->accountId)
            ->where('is_active', true)
            ->where('effective_from', '<=', $this->payrollDate)
            ->where(function($q) {
                $q->where('effective_to', '>=', $this->payrollDate)
                  ->orWhereNull('effective_to');
            })
            ->orderBy('priority_order')
            ->get();

        $breakdown = [];
        $total = 0;

        foreach ($contributions as $contribution) {
            if (!$this->contributionApplies($contribution, $employee)) {
                continue;
            }

            $amount = $this->calculateContributionAmount($contribution, $employee, $grossSalary, $basicSalary);

            if ($amount > 0) {
                $breakdown[] = [
                    'name' => $contribution->name,
                    'code' => $contribution->code,
                    'category' => $contribution->category,
                    'amount' => $amount,
                    'calculation' => $this->getCalculationDescription($contribution)
                ];

                $total += $amount;
            }
        }

        return [
            'breakdown' => $breakdown,
            'total' => $total
        ];
    }

    /**
     * Calculate overtime amount for the period
     */
    protected function calculateOvertime($employee)
    {
        $overtimeRequests = OvertimeRequest::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->whereBetween('overtime_date', [$this->payrollStart, $this->payrollEnd])
            ->get();

        $dailyRate = $employee->basic_salary / $this->workingDaysInMonth;
        $hourlyRate = $dailyRate / $this->standardHours;

        $totalAmount = 0;
        foreach ($overtimeRequests as $overtime) {
            $totalAmount += $overtime->hours * $hourlyRate * $overtime->multiplier;
        }

        return $totalAmount;
    }

    /**
     * Get pending bonuses for employee
     */
    protected function getPendingBonuses($employee)
    {
        $bonuses = Bonus::where('employee_id', $employee->id)
            ->whereNull('payroll_run_id')
            ->get();

        $total = $bonuses->sum('amount');

        return $total;
    }

    /**
     * Calculate unpaid leave deduction
     */
    protected function calculateUnpaidLeave($employee)
    {
        $unpaidLeaves = LeaveApplication::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->whereHas('leaveType', function ($query) {
                $query->where('is_paid', false);
            })
            ->where(function ($query) {
                $query->whereBetween('start_date', [$this->payrollStart, $this->payrollEnd])
                    ->orWhereBetween('end_date', [$this->payrollStart, $this->payrollEnd])
                    ->orWhere(function ($overlap) {
                        $overlap->where('start_date', '<=', $this->payrollStart)
                            ->where('end_date', '>=', $this->payrollEnd);
                    });
            })
            ->sum('days_applied');

        return $unpaidLeaves;
    }

    /**
     * Calculate unpaid leave deduction amount
     */
    protected function calculateUnpaidLeaveDeduction($basicSalary, $unpaidDays)
    {
        if ($unpaidDays == 0) return 0;

        $dailyRate = $basicSalary / $this->workingDaysInMonth;
        return $unpaidDays * $dailyRate;
    }

    /**
     * Check if employee was hired in this payroll period
     */
    protected function isNewHire($employee)
    {
        return $employee->hire_date->between($this->payrollStart, $this->payrollEnd);
    }

    /**
     * Check if employee was terminated in this payroll period
     */
    protected function isTerminated($employee)
    {
        return $employee->termination_date &&
               $employee->termination_date->between($this->payrollStart, $this->payrollEnd);
    }

    /**
     * Calculate pro-rata salary
     */
    protected function calculateProRata($salary, $daysWorked)
    {
        return ($salary / $this->workingDaysInMonth) * $daysWorked;
    }

    /**
     * Calculate days worked between two dates
     */
    protected function calculateDaysWorked($startDate, $endDate)
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $days = 0;
        $current = $start->copy();

        while ($current <= $end) {
            if (!$current->isWeekend()) {
                $days++;
            }
            $current->addDay();
        }

        return $days;
    }

    /**
     * Calculate working days in month
     */
    protected function calculateWorkingDays($start, $end)
    {
        $days = 0;
        $current = $start->copy();

        while ($current <= $end) {
            if (!$current->isWeekend()) {
                $days++;
            }
            $current->addDay();
        }

        return $days;
    }

    /**
     * Get attendance summary for the period
     */
    protected function getAttendanceSummary($employee)
    {
        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$this->payrollStart, $this->payrollEnd])
            ->get();

        return [
            'present' => $attendances->whereIn('status', ['present', 'late'])->count(),
            'absent' => $attendances->where('status', 'absent')->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'leave' => $attendances->where('status', 'leave')->count(),
            'total_days' => $attendances->count(),
            'total_hours' => $attendances->sum('total_hours'),
            'overtime_hours' => $attendances->sum('overtime_hours')
        ];
    }

    /**
     * Update loan balances after deduction
     */
    protected function updateLoanBalances($employee, $deductedAmount)
    {
        if ($deductedAmount <= 0) return;

        $activeLoans = Loan::where('employee_id', $employee->id)
            ->whereIn('status', ['approved', 'disbursed'])
            ->orderBy('created_at')
            ->get();

        $remainingDeduction = $deductedAmount;

        foreach ($activeLoans as $loan) {
            if ($remainingDeduction <= 0) break;

            $deductionForLoan = min($remainingDeduction, $loan->monthly_installment);
            $loan->remaining_balance -= $deductionForLoan;
            $loan->months_paid++;

            if ($loan->remaining_balance <= 0) {
                $loan->status = 'completed';
            }

            $loan->save();
            $remainingDeduction -= $deductionForLoan;
        }
    }

    /**
     * Update advance balances after deduction
     */
    protected function updateAdvanceBalances($employee, $deductedAmount)
    {
        if ($deductedAmount <= 0) return;

        $activeAdvances = SalaryAdvance::where('employee_id', $employee->id)
            ->whereIn('status', ['approved', 'disbursed'])
            ->get();

        $remainingDeduction = $deductedAmount;

        foreach ($activeAdvances as $advance) {
            if ($remainingDeduction <= 0) break;

            $deductionForAdvance = min($remainingDeduction, $advance->monthly_deduction);
            $advance->remaining_balance -= $deductionForAdvance;
            $advance->months_paid++;

            if ($advance->remaining_balance <= 0) {
                $advance->status = 'completed';
            }

            $advance->save();
            $remainingDeduction -= $deductionForAdvance;
        }
    }

    /**
     * Mark bonuses as processed
     */
    protected function markBonusesProcessed($employee)
    {
        Bonus::where('employee_id', $employee->id)
            ->whereNull('payroll_run_id')
            ->update(['payroll_run_id' => $this->payrollRun->id]);
    }

    /**
     * Check if deduction applies to employee
     */
    protected function deductionApplies($deduction, $employee)
    {
        $applicability = $deduction->applicability;

        if (!$applicability || $applicability['type'] === 'all_employees') {
            return true;
        }

        // Check employee attributes for conditions
        if ($applicability['type'] === 'condition') {
            $attribute = \App\Models\EmployeeAttribute::where('employee_id', $employee->id)
                ->where('attribute_key', $applicability['field'])
                ->where('effective_from', '<=', $this->payrollDate)
                ->where(function($q) {
                    $q->where('effective_to', '>=', $this->payrollDate)
                      ->orWhereNull('effective_to');
                })
                ->first();

            if (!$attribute) return false;

            $value = $attribute->attribute_value;

            switch ($applicability['operator']) {
                case '=': return $value == $applicability['value'];
                case '!=': return $value != $applicability['value'];
                default: return false;
            }
        }

        return true;
    }

    /**
     * Check if contribution applies to employee
     */
    protected function contributionApplies($contribution, $employee)
    {
        $applicability = $contribution->applicability;

        if (!$applicability || $applicability['type'] === 'all_employees') {
            return true;
        }

        return true;
    }

    /**
     * Calculate deduction amount based on configuration
     */
    protected function calculateDeductionAmount($deduction, $employee, $taxableIncome, $grossSalary, $basicSalary)
    {
        $config = $deduction->calculation_config;

        switch ($config['type']) {
            case 'percentage':
                $base = $this->getBaseValue($config['base'], $employee, $taxableIncome, $grossSalary, $basicSalary);
                $amount = $base * ($config['value'] / 100);

                if (isset($config['cap'])) {
                    $amount = min($amount, $config['cap']);
                }
                return round($amount, 2);

            case 'fixed':
                return $config['value'];

            case 'progressive':
                return $this->calculateProgressiveTax($config['brackets'], $taxableIncome);

            default:
                return 0;
        }
    }

    /**
     * Calculate contribution amount
     */
    protected function calculateContributionAmount($contribution, $employee, $grossSalary, $basicSalary)
    {
        $config = $contribution->calculation_config;

        if ($config['type'] === 'percentage') {
            $base = $this->getBaseValue($config['base'], $employee, 0, $grossSalary, $basicSalary);
            $amount = $base * ($config['value'] / 100);

            if (isset($config['cap'])) {
                $amount = min($amount, $config['cap']);
            }
            return round($amount, 2);
        }

        if ($config['type'] === 'fixed') {
            return $config['value'];
        }

        return 0;
    }

    /**
     * Get base value for calculation
     */
    protected function getBaseValue($base, $employee, $taxableIncome, $grossSalary, $basicSalary)
    {
        switch ($base) {
            case 'basic_salary':
                return $basicSalary;
            case 'gross_salary':
                return $grossSalary;
            case 'taxable_income':
                return $taxableIncome;
            default:
                return $grossSalary;
        }
    }

    /**
     * Calculate progressive tax (PAYE)
     */
    protected function calculateProgressiveTax($brackets, $income)
    {
        $tax = 0;

        foreach ($brackets as $bracket) {
            $min = $bracket[0] ?? $bracket['min'];
            $max = $bracket[1] ?? $bracket['max'] ?? null;
            $rate = $bracket[2] ?? $bracket['rate'] ?? 0;

            if ($income > $min) {
                $taxable = $max ? min($income, $max) - $min : $income - $min;
                $tax += $taxable * ($rate / 100);
            }

            if ($max && $income <= $max) {
                break;
            }
        }

        return round($tax, 2);
    }

    /**
     * Get calculation description
     */
    protected function getCalculationDescription($item)
    {
        $config = $item->calculation_config;

        switch ($config['type']) {
            case 'percentage':
                return "{$config['value']}% of " . str_replace('_', ' ', $config['base']);
            case 'fixed':
                return "Fixed amount of " . number_format($config['value'], 2);
            case 'progressive':
                return "Progressive tax brackets";
            default:
                return "Custom calculation";
        }
    }
}
