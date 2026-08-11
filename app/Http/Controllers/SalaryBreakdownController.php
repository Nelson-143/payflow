<?php
// app/Http/Controllers/SalaryBreakdownController.php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\SalaryComponent;
use App\Models\Deduction;
use App\Models\Contribution;
use App\Models\EmployeeSalaryStructure;
use App\Models\EmployeeDeduction;
use App\Models\EmployeeAttribute;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SalaryBreakdownController extends Controller
{
    /**
     * Display payroll summary for all employees with search.
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;
        $payrollDate = $request->payroll_date ? Carbon::parse($request->payroll_date) : Carbon::now();

        // Get all active employees with filters
        $query = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        // Branch filter
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        // Department filter
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $employees = $query->orderBy('first_name')->get();

        // Get all salary components for headers
        $salaryComponents = SalaryComponent::where('account_id', $accountId)
            ->where('is_active', true)
            ->where('is_part_of_gross', true)
            ->orderBy('sort_order')
            ->get();

        // Get all deductions for headers
        $deductions = Deduction::where('account_id', $accountId)
            ->where('is_active', true)
            ->orderBy('priority_order')
            ->get();

        // Get all contributions for headers
        $contributions = Contribution::where('account_id', $accountId)
            ->where('is_active', true)
            ->orderBy('priority_order')
            ->get();

        // Get branches and departments for filters
        $branches = \App\Models\Branch::where('account_id', $accountId)->get();
        $departments = \App\Models\Department::where('account_id', $accountId)->get();

        // Calculate payroll for each employee
        $payrollData = [];
        $summaryTotals = [
            'gross_salary' => 0,
            'total_deductions' => 0,
            'net_salary' => 0,
            'employer_contributions' => 0,
            'total_employer_cost' => 0,
            'employee_count' => 0
        ];

        // Component totals for summary
        $componentTotals = [];
        $deductionTotals = [];
        $contributionTotals = [];

        foreach ($employees as $employee) {
            $payroll = $this->calculateEmployeePayroll($employee, $payrollDate);
            $payrollData[$employee->id] = $payroll;

            // Update summary totals
            $summaryTotals['gross_salary'] += $payroll['gross_salary'];
            $summaryTotals['total_deductions'] += $payroll['total_deductions'];
            $summaryTotals['net_salary'] += $payroll['net_salary'];
            $summaryTotals['employer_contributions'] += $payroll['employer_contributions_total'];
            $summaryTotals['total_employer_cost'] += $payroll['total_employer_cost'];
            $summaryTotals['employee_count']++;

            // Update component totals (earnings)
            foreach ($payroll['earnings']['components'] as $component) {
                if (!isset($componentTotals[$component['code']])) {
                    $componentTotals[$component['code']] = [
                        'name' => $component['name'],
                        'code' => $component['code'],
                        'total' => 0
                    ];
                }
                $componentTotals[$component['code']]['total'] += $component['amount'];
            }

            // Update deduction totals
            foreach ($payroll['deductions']['items'] as $deduction) {
                if (!isset($deductionTotals[$deduction['code']])) {
                    $deductionTotals[$deduction['code']] = [
                        'name' => $deduction['name'],
                        'code' => $deduction['code'],
                        'total' => 0
                    ];
                }
                $deductionTotals[$deduction['code']]['total'] += $deduction['amount'];
            }

            // Update contribution totals
            foreach ($payroll['employer_contributions']['items'] as $contribution) {
                if (!isset($contributionTotals[$contribution['code']])) {
                    $contributionTotals[$contribution['code']] = [
                        'name' => $contribution['name'],
                        'code' => $contribution['code'],
                        'total' => 0
                    ];
                }
                $contributionTotals[$contribution['code']]['total'] += $contribution['amount'];
            }
        }

        // Get selected employee for detailed view
        $selectedEmployee = null;
        $selectedEmployeePayroll = null;
        if ($request->filled('view_employee')) {
            $selectedEmployee = Employee::where('account_id', $accountId)
                ->where('id', $request->view_employee)
                ->first();
            if ($selectedEmployee) {
                $selectedEmployeePayroll = $payrollData[$selectedEmployee->id] ?? null;
            }
        }

        return view('salary-breakdown.index', compact(
            'employees',
            'payrollData',
            'salaryComponents',
            'deductions',
            'contributions',
            'branches',
            'departments',
            'summaryTotals',
            'componentTotals',
            'deductionTotals',
            'contributionTotals',
            'payrollDate',
            'selectedEmployee',
            'selectedEmployeePayroll'
        ));
    }

    /**
     * Calculate complete payroll for a single employee.
     */
    private function calculateEmployeePayroll($employee, $payrollDate)
    {
        // ==========================================
        // 1. SALARY COMPONENTS (Earnings)
        // ==========================================
        $salaryStructures = EmployeeSalaryStructure::where('employee_id', $employee->id)
            ->where('is_active', true)
            ->where('effective_from', '<=', $payrollDate)
            ->where(function($q) use ($payrollDate) {
                $q->where('effective_to', '>=', $payrollDate)
                  ->orWhereNull('effective_to');
            })
            ->with('salaryComponent')
            ->get();

        $basicSalary = 0;
        $componentBreakdown = [];
        $grossSalary = 0;

        foreach ($salaryStructures as $structure) {
            $amount = $structure->custom_value ?? $structure->amount ?? 0;
            $component = $structure->salaryComponent;

            if (!$component) continue;

            $componentBreakdown[] = [
                'id' => $component->id,
                'name' => $component->name,
                'code' => $component->code,
                'amount' => $amount,
                'is_taxable' => $component->is_taxable ?? false,
                'is_part_of_gross' => $component->is_part_of_gross ?? true
            ];

            if ($component->component_type === 'basic') {
                $basicSalary = $amount;
            }

            if ($component->is_part_of_gross) {
                $grossSalary += $amount;
            }
        }

        // ==========================================
        // 2. DEDUCTIONS
        // ==========================================
        $deductionItems = Deduction::where('account_id', $employee->account_id)
            ->where('is_active', true)
            ->where('effective_from', '<=', $payrollDate)
            ->where(function($q) use ($payrollDate) {
                $q->where('effective_to', '>=', $payrollDate)
                  ->orWhereNull('effective_to');
            })
            ->orderBy('priority_order')
            ->get();

        $employeeDeductions = EmployeeDeduction::where('employee_id', $employee->id)
            ->where('is_active', true)
            ->where('effective_from', '<=', $payrollDate)
            ->where(function($q) use ($payrollDate) {
                $q->where('effective_to', '>=', $payrollDate)
                  ->orWhereNull('effective_to');
            })
            ->get();

        $calculatedDeductions = [];
        $totalDeductions = 0;
        $taxableIncome = $grossSalary;

        foreach ($deductionItems as $deduction) {
            if (!$this->deductionApplies($deduction, $employee, $payrollDate)) {
                continue;
            }

            $amount = $this->calculateDeductionAmount($deduction, $employee, $taxableIncome, $grossSalary, $basicSalary);

            // Check for employee-specific override
            $employeeSpecific = $employeeDeductions->where('deduction_id', $deduction->id)->first();
            if ($employeeSpecific && isset($employeeSpecific->custom_amount) && $employeeSpecific->custom_amount > 0) {
                $amount = $employeeSpecific->custom_amount;
            }

            if ($amount > 0) {
                $calculatedDeductions[] = [
                    'name' => $deduction->name,
                    'code' => $deduction->code,
                    'category' => $deduction->category,
                    'amount' => $amount,
                    'calculation' => $this->getCalculationDescription($deduction, $employee, $grossSalary, $basicSalary)
                ];

                $totalDeductions += $amount;

                if ($deduction->reduces_taxable_income) {
                    $taxableIncome -= $amount;
                }
            }
        }

        // ==========================================
        // 3. NET SALARY
        // ==========================================
        $netSalary = max(0, $grossSalary - $totalDeductions);

        // ==========================================
        // 4. EMPLOYER CONTRIBUTIONS
        // ==========================================
        $contributionItems = Contribution::where('account_id', $employee->account_id)
            ->where('is_active', true)
            ->where('effective_from', '<=', $payrollDate)
            ->where(function($q) use ($payrollDate) {
                $q->where('effective_to', '>=', $payrollDate)
                  ->orWhereNull('effective_to');
            })
            ->orderBy('priority_order')
            ->get();

        $calculatedContributions = [];
        $totalContributions = 0;

        foreach ($contributionItems as $contribution) {
            if (!$this->contributionApplies($contribution, $employee, $payrollDate)) {
                continue;
            }

            $amount = $this->calculateContributionAmount($contribution, $employee, $grossSalary, $basicSalary);

            if ($amount > 0) {
                $calculatedContributions[] = [
                    'name' => $contribution->name,
                    'code' => $contribution->code,
                    'category' => $contribution->category,
                    'amount' => $amount,
                    'calculation' => $this->getContributionCalculationDescription($contribution, $employee, $grossSalary, $basicSalary)
                ];

                $totalContributions += $amount;
            }
        }

        return [
            'employee_id' => $employee->id,
            'employee_name' => $employee->full_name,
            'employee_code' => $employee->employee_code,
            'branch' => $employee->branch->name ?? 'N/A',
            'department' => $employee->department->name ?? 'N/A',
            'position' => $employee->position->title ?? 'N/A',
            'gross_salary' => $grossSalary,
            'total_deductions' => $totalDeductions,
            'net_salary' => $netSalary,
            'employer_contributions_total' => $totalContributions,
            'total_employer_cost' => $grossSalary + $totalContributions,
            'earnings' => [
                'components' => $componentBreakdown,
                'basic_salary' => $basicSalary,
                'gross_salary' => $grossSalary
            ],
            'deductions' => [
                'items' => $calculatedDeductions,
                'total' => $totalDeductions,
                'taxable_income' => $taxableIncome
            ],
            'employer_contributions' => [
                'items' => $calculatedContributions,
                'total' => $totalContributions
            ]
        ];
    }

    private function deductionApplies($deduction, $employee, $payrollDate)
    {
        // Get applicability as array (since it's stored as JSON)
        $applicability = $deduction->applicability;

        if (!$applicability || !is_array($applicability) || $applicability['type'] ?? '' === 'all_employees') {
            return true;
        }

        if (($applicability['type'] ?? '') === 'condition') {
            $attribute = EmployeeAttribute::where('employee_id', $employee->id)
                ->where('attribute_key', $applicability['field'] ?? '')
                ->where('effective_from', '<=', $payrollDate)
                ->where(function($q) use ($payrollDate) {
                    $q->where('effective_to', '>=', $payrollDate)
                      ->orWhereNull('effective_to');
                })
                ->first();

            if (!$attribute) return false;
            $value = $attribute->attribute_value;

            $operator = $applicability['operator'] ?? '=';
            $compareValue = $applicability['value'] ?? '';

            switch ($operator) {
                case '=': return $value == $compareValue;
                case '!=': return $value != $compareValue;
                case '>': return $value > $compareValue;
                case '<': return $value < $compareValue;
                case '>=': return $value >= $compareValue;
                case '<=': return $value <= $compareValue;
                default: return false;
            }
        }
        return true;
    }

    private function contributionApplies($contribution, $employee, $payrollDate)
    {
        // Get applicability as array
        $applicability = $contribution->applicability;

        if (!$applicability || !is_array($applicability) || $applicability['type'] ?? '' === 'all_employees') {
            return true;
        }

        // Add more complex logic here if needed
        return true;
    }

    private function calculateDeductionAmount($deduction, $employee, $taxableIncome, $grossSalary, $basicSalary)
    {
        $config = $deduction->calculation_config;

        // Handle if config is null or not an array
        if (!$config || !is_array($config)) {
            return 0;
        }

        switch ($config['type'] ?? 'fixed') {
            case 'percentage':
                $base = $config['base'] ?? 'gross_salary';
                $baseValue = $this->getBaseValue($base, $employee, $taxableIncome, $grossSalary, $basicSalary);
                $amount = $baseValue * (($config['value'] ?? 0) / 100);
                if (isset($config['cap'])) {
                    $amount = min($amount, $config['cap']);
                }
                return round($amount, 2);
            case 'fixed':
                return $config['value'] ?? 0;
            case 'progressive':
                return $this->calculateProgressive($config['brackets'] ?? [], $taxableIncome);
            default:
                return 0;
        }
    }

    private function calculateContributionAmount($contribution, $employee, $grossSalary, $basicSalary)
    {
        $config = $contribution->calculation_config;

        if (!$config || !is_array($config)) {
            return 0;
        }

        if (($config['type'] ?? '') === 'percentage') {
            $base = $config['base'] ?? 'gross_salary';
            $baseValue = $this->getBaseValue($base, $employee, 0, $grossSalary, $basicSalary);
            $amount = $baseValue * (($config['value'] ?? 0) / 100);
            if (isset($config['cap'])) {
                $amount = min($amount, $config['cap']);
            }
            return round($amount, 2);
        }

        if (($config['type'] ?? '') === 'fixed') {
            return $config['value'] ?? 0;
        }

        return 0;
    }

    private function getBaseValue($base, $employee, $taxableIncome, $grossSalary, $basicSalary)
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

    private function calculateProgressive($brackets, $income)
    {
        if (empty($brackets) || !is_array($brackets)) {
            return 0;
        }

        $tax = 0;
        foreach ($brackets as $bracket) {
            // Handle both numeric array and associative array formats
            if (is_array($bracket)) {
                $min = $bracket[0] ?? $bracket['min'] ?? 0;
                $max = $bracket[1] ?? $bracket['max'] ?? null;
                $rate = $bracket[2] ?? $bracket['rate'] ?? 0;
            } else {
                continue;
            }

            if ($income > $min) {
                $taxable = $max ? min($income, $max) - $min : $income - $min;
                $tax += $taxable * ($rate / 100);
            }
            if ($max && $income <= $max) break;
        }
        return round($tax, 2);
    }

    private function getCalculationDescription($deduction, $employee, $grossSalary, $basicSalary)
    {
        $config = $deduction->calculation_config;

        if (!$config || !is_array($config)) {
            return "Custom calculation";
        }

        switch ($config['type'] ?? 'fixed') {
            case 'percentage':
                $base = $config['base'] ?? 'gross_salary';
                $baseValue = $this->getBaseValue($base, $employee, 0, $grossSalary, $basicSalary);
                return "{$config['value']}% of " . str_replace('_', ' ', $base) . " (" . number_format($baseValue, 2) . ")";
            case 'fixed':
                return "Fixed amount: " . number_format($config['value'] ?? 0, 2);
            case 'progressive':
                return "Progressive tax brackets";
            default:
                return "Custom calculation";
        }
    }

    private function getContributionCalculationDescription($contribution, $employee, $grossSalary, $basicSalary)
    {
        $config = $contribution->calculation_config;

        if (!$config || !is_array($config)) {
            return "Custom calculation";
        }

        if (($config['type'] ?? '') === 'percentage') {
            $base = $config['base'] ?? 'gross_salary';
            $baseValue = $this->getBaseValue($base, $employee, 0, $grossSalary, $basicSalary);
            return "{$config['value']}% of " . str_replace('_', ' ', $base) . " (" . number_format($baseValue, 2) . ")";
        }

        if (($config['type'] ?? '') === 'fixed') {
            return "Fixed amount: " . number_format($config['value'] ?? 0, 2);
        }

        return "Custom calculation";
    }
}
