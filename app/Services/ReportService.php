<?php
// app/Services/ReportService.php

namespace App\Services;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\LeaveApplication;
use App\Models\Loan;
use App\Models\SalaryAdvance;
use App\Models\PayrollRun;
use App\Models\EmployeePayroll;
use App\Models\Deduction;
use App\Models\Contribution;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportService
{
    protected $accountId;
    protected $parameters;
    protected $data;

    /**
     * Constructor - accountId is optional to work with dependency injection
     */
    public function __construct($accountId = null, $parameters = [])
    {
        $this->accountId = $accountId;
        $this->parameters = $parameters;
    }

    /**
     * Set account ID (for cases where it's not passed in constructor)
     */
    public function setAccountId($accountId)
    {
        $this->accountId = $accountId;
        return $this;
    }

    /**
     * Set parameters
     */
    public function setParameters($parameters)
    {
        $this->parameters = $parameters;
        return $this;
    }

    /**
     * Employee List Report
     */
    public function employeeListReport()
    {
        $query = Employee::with(['branch', 'department', 'position', 'contacts', 'bankDetails'])
            ->where('account_id', $this->accountId);

        // Apply filters
        if (!empty($this->parameters['branch_id'])) {
            $query->where('branch_id', $this->parameters['branch_id']);
        }
        if (!empty($this->parameters['department_id'])) {
            $query->where('department_id', $this->parameters['department_id']);
        }
        if (!empty($this->parameters['position_id'])) {
            $query->where('position_id', $this->parameters['position_id']);
        }
        if (!empty($this->parameters['employment_status'])) {
            $query->where('employment_status', $this->parameters['employment_status']);
        }
        if (!empty($this->parameters['search'])) {
            $search = $this->parameters['search'];
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $employees = $query->orderBy($this->parameters['sort_by'] ?? 'first_name',
                                      $this->parameters['sort_direction'] ?? 'asc')
                          ->get();

        $this->data = $employees->map(function($employee) {
            $primaryPhone = $employee->contacts->where('type', 'phone')->first();
            $primaryEmail = $employee->contacts->where('type', 'email')->first();
            $bankDetail = $employee->bankDetails->where('is_active', true)->first();

            return [
                'Employee Code' => $employee->employee_code,
                'Full Name' => $employee->full_name,
                'Branch' => $employee->branch->name ?? 'N/A',
                'Department' => $employee->department->name ?? 'N/A',
                'Position' => $employee->position->title ?? 'N/A',
                'Employment Status' => ucfirst($employee->employment_status),
                'Hire Date' => $employee->hire_date->format('d/m/Y'),
                'Email' => $primaryEmail->value ?? 'N/A',
                'Phone' => $primaryPhone->value ?? 'N/A',
                'Gender' => ucfirst($employee->gender ?? 'N/A'),
                'Date of Birth' => $employee->date_of_birth?->format('d/m/Y') ?? 'N/A',
                'National ID' => $employee->national_id ?? 'N/A',
                'TIN' => $employee->tax_id ?? 'N/A',
                'Bank' => $bankDetail->bank_name ?? 'N/A',
                'Account Number' => $bankDetail->account_number ?? 'N/A',
                'Biometric ID' => $employee->biometric_id ?? 'N/A',
            ];
        })->values()->all();

        return $this;
    }

    /**
     * Attendance Summary Report
     */
    public function attendanceSummaryReport()
    {
        $startDate = Carbon::parse($this->parameters['date_from'] ?? now()->startOfMonth());
        $endDate = Carbon::parse($this->parameters['date_to'] ?? now()->endOfMonth());

        $attendances = Attendance::with(['employee.department'])
            ->where('account_id', $this->accountId)
            ->whereBetween('date', [$startDate, $endDate]);

        if (!empty($this->parameters['employee_id'])) {
            $attendances->where('employee_id', $this->parameters['employee_id']);
        }

        if (!empty($this->parameters['department_id'])) {
            $attendances->whereHas('employee', function ($query) {
                $query->where('department_id', $this->parameters['department_id']);
            });
        }

        $attendances = $attendances->get()
            ->groupBy('employee_id');

        $this->data = [];

        foreach ($attendances as $employeeId => $records) {
            $employee = $records->first()->employee;
            $this->data[] = [
                'Employee Code' => $employee->employee_code,
                'Employee Name' => $employee->full_name,
                'Department' => $employee->department->name ?? 'N/A',
                'Present Days' => $records->whereIn('status', ['present', 'late'])->count(),
                'Absent Days' => $records->where('status', 'absent')->count(),
                'Late Days' => $records->where('status', 'late')->count(),
                'Half Days' => $records->where('status', 'half_day')->count(),
                'Leave Days' => $records->where('status', 'leave')->count(),
                'Total Hours' => $records->sum('total_hours'),
                'Overtime Hours' => $records->sum('overtime_hours'),
                'Attendance Rate' => $records->count() > 0
                    ? round(($records->whereIn('status', ['present', 'late'])->count() / $records->count()) * 100, 1)
                    : 0,
            ];
        }

        return $this;
    }

    /**
     * Payroll Summary Report
     */
    public function payrollSummaryReport()
    {
        $payrollMonth = Carbon::parse($this->parameters['payroll_month'] ?? now());

        $payrollRuns = PayrollRun::where('account_id', $this->accountId)
            ->whereYear('payroll_month', $payrollMonth->year)
            ->whereMonth('payroll_month', $payrollMonth->month)
            ->where('status', '!=', 'cancelled')
            ->get();

        if ($payrollRuns->isEmpty()) {
            $this->data = [];
            return $this;
        }

        $employeePayrolls = EmployeePayroll::with(['employee.branch', 'employee.department', 'payrollRun'])
            ->whereIn('payroll_run_id', $payrollRuns->pluck('id'));

        if (!empty($this->parameters['branch_id'])) {
            $employeePayrolls->whereHas('employee', function ($query) {
                $query->where('branch_id', $this->parameters['branch_id']);
            });
        }

        $employeePayrolls = $employeePayrolls->get();

        $this->data = $employeePayrolls->map(function($ep) {
            $periodStart = $ep->payrollRun?->period_start ?? $ep->payrollRun?->payroll_month?->copy()->startOfMonth();
            $periodEnd = $ep->payrollRun?->period_end ?? $ep->payrollRun?->payroll_month?->copy()->endOfMonth();

            return [
                'Pay Period' => $periodStart && $periodEnd
                    ? Carbon::parse($periodStart)->format('d M Y') . ' - ' . Carbon::parse($periodEnd)->format('d M Y')
                    : 'N/A',
                'Payroll Type' => ucfirst(str_replace('_', ' ', $ep->payrollRun->payroll_type ?? 'regular')),
                'Employee Code' => $ep->employee->employee_code,
                'Employee Name' => $ep->employee->full_name,
                'Branch' => $ep->employee->branch->name ?? 'N/A',
                'Department' => $ep->employee->department->name ?? 'N/A',
                'Basic Salary' => $ep->basic_salary,
                'Allowances' => $ep->total_allowances,
                'Overtime' => $ep->overtime_amount,
                'Bonuses' => $ep->bonus_amount,
                'Gross Salary' => $ep->gross_salary,
                'Total Deductions' => $ep->total_deductions,
                'Net Pay' => $ep->net_pay,
                'PAYE' => $ep->paye_amount,
                'NSSF' => $ep->nssf_amount,
                'Loan Deduction' => $ep->loan_deductions,
                'Advance Deduction' => $ep->advance_deductions,
            ];
        })->values()->all();

        return $this;
    }

    /**
     * Leave Analysis Report
     */
    public function leaveAnalysisReport()
    {
        $year = $this->parameters['year'] ?? now()->year;
        $startDate = Carbon::create($year, 1, 1);
        $endDate = Carbon::create($year, 12, 31);

        $leaveApplications = LeaveApplication::with(['employee.department', 'leaveType'])
            ->where('account_id', $this->accountId)
            ->whereBetween('start_date', [$startDate, $endDate])
            ->where('status', 'approved');

        if (!empty($this->parameters['department_id'])) {
            $leaveApplications->whereHas('employee', function ($query) {
                $query->where('department_id', $this->parameters['department_id']);
            });
        }

        $leaveApplications = $leaveApplications->get()
            ->groupBy('employee_id');

        $this->data = [];

        foreach ($leaveApplications as $employeeId => $leaves) {
            $employee = $leaves->first()->employee;
            $leaveBreakdown = [];
            foreach ($leaves->groupBy('leave_type_id') as $typeId => $typeLeaves) {
                $leaveType = $typeLeaves->first()->leaveType;
                $leaveBreakdown[] = [
                    'type' => $leaveType->name,
                    'days' => $typeLeaves->sum('days_applied')
                ];
            }

            $this->data[] = [
                'Employee Code' => $employee->employee_code,
                'Employee Name' => $employee->full_name,
                'Department' => $employee->department->name ?? 'N/A',
                'Total Leave Days' => $leaves->sum('days_applied'),
                'Leave Breakdown' => json_encode($leaveBreakdown),
                'Number of Leaves' => $leaves->count(),
            ];
        }

        return $this;
    }

    /**
     * Loan Portfolio Report
     */
    public function loanPortfolioReport()
    {
        $loans = Loan::with(['employee', 'loanType'])
            ->where('account_id', $this->accountId);

        if (!empty($this->parameters['status'])) {
            $loans->where('status', $this->parameters['status']);
        }

        $loans = $loans->get();

        $this->data = $loans->map(function($loan) {
            return [
                'Loan ID' => $loan->uuid,
                'Employee Code' => $loan->employee->employee_code,
                'Employee Name' => $loan->employee->full_name,
                'Loan Type' => $loan->loanType->name ?? 'N/A',
                'Principal Amount' => $loan->amount,
                'Interest Rate' => $loan->interest_rate . '%',
                'Total Payable' => $loan->total_repayable,
                'Monthly Installment' => $loan->monthly_installment,
                'Repayment Period' => $loan->repayment_period . ' months',
                'Remaining Balance' => $loan->remaining_balance,
                'Paid Amount' => $loan->total_repayable - $loan->remaining_balance,
                'Status' => ucfirst($loan->status),
                'Disbursement Date' => $loan->disbursement_date?->format('d/m/Y') ?? 'Not disbursed',
            ];
        })->values()->all();

        return $this;
    }

    /**
     * Deduction Analysis Report
     */
    public function deductionAnalysisReport()
    {
        $startDate = Carbon::parse($this->parameters['date_from'] ?? now()->startOfMonth());
        $endDate = Carbon::parse($this->parameters['date_to'] ?? now()->endOfMonth());

        $deductionsSummary = DB::table('employee_payrolls')
            ->join('payroll_runs', 'employee_payrolls.payroll_run_id', '=', 'payroll_runs.id')
            ->where('payroll_runs.account_id', $this->accountId)
            ->whereBetween('payroll_runs.payroll_month', [$startDate, $endDate])
            ->select(
                DB::raw('SUM(paye_amount) as total_paye'),
                DB::raw('SUM(nssf_amount) as total_nssf'),
                DB::raw('SUM(loan_deductions) as total_loans'),
                DB::raw('SUM(advance_deductions) as total_advances'),
                DB::raw('COUNT(DISTINCT employee_id) as employee_count')
            )
            ->first();

        $this->data = [
            'Period' => $startDate->format('M Y') . ' - ' . $endDate->format('M Y'),
            'Total PAYE' => $deductionsSummary->total_paye ?? 0,
            'Total NSSF' => $deductionsSummary->total_nssf ?? 0,
            'Total Loan Deductions' => $deductionsSummary->total_loans ?? 0,
            'Total Salary Advances' => $deductionsSummary->total_advances ?? 0,
            'Total Deductions' => ($deductionsSummary->total_paye ?? 0) + ($deductionsSummary->total_nssf ?? 0) +
                                 ($deductionsSummary->total_loans ?? 0) + ($deductionsSummary->total_advances ?? 0),
            'Employees Affected' => $deductionsSummary->employee_count ?? 0,
        ];

        return $this;
    }

    /**
     * Employer Cost Report
     */
    public function employerCostReport()
    {
        $payrollMonth = Carbon::parse($this->parameters['payroll_month'] ?? now());

        $payrollRuns = PayrollRun::where('account_id', $this->accountId)
            ->whereYear('payroll_month', $payrollMonth->year)
            ->whereMonth('payroll_month', $payrollMonth->month)
            ->where('status', '!=', 'cancelled')
            ->get();

        if ($payrollRuns->isEmpty()) {
            $this->data = [];
            return $this;
        }

        $employeePayrolls = EmployeePayroll::with('employee')
            ->whereIn('payroll_run_id', $payrollRuns->pluck('id'))
            ->get();

        $grossSalaryTotal = (float) $employeePayrolls->sum('gross_salary');
        $employerContributionsTotal = (float) $employeePayrolls->sum('total_employer_cost');
        $totalEmployerCost = $grossSalaryTotal + $employerContributionsTotal;

        $this->data = [
            'Payroll Period' => $payrollMonth->format('F Y'),
            'Payment Date' => $payrollRuns->pluck('payment_date')->filter()->sort()->map(fn ($date) => Carbon::parse($date)->format('d/m/Y'))->implode(', '),
            'Payroll Runs' => $payrollRuns->count(),
            'Total Employees' => $employeePayrolls->count(),
            'Gross Salary Total' => $grossSalaryTotal,
            'Employer Contributions' => $employerContributionsTotal,
            'Total Employer Cost' => $totalEmployerCost,
            'Average Cost Per Employee' => $employeePayrolls->count() > 0
                ? $totalEmployerCost / $employeePayrolls->count()
                : 0,
        ];

        return $this;
    }

    /**
     * Employer Contribution Analysis Report
     */
    public function contributionAnalysisReport()
    {
        $startDate = Carbon::parse($this->parameters['date_from'] ?? now()->startOfMonth());
        $endDate = Carbon::parse($this->parameters['date_to'] ?? now()->endOfMonth());

        $employeePayrolls = EmployeePayroll::with(['employee'])
            ->whereHas('payrollRun', function ($query) use ($startDate, $endDate) {
                $query->where('account_id', $this->accountId)
                    ->whereBetween('payroll_month', [$startDate, $endDate]);
            })
            ->get();

        $rows = [];

        foreach ($employeePayrolls as $employeePayroll) {
            foreach ($employeePayroll->employer_contributions ?? [] as $contribution) {
                $key = $contribution['code'] ?? $contribution['name'] ?? 'other';

                if (!isset($rows[$key])) {
                    $rows[$key] = [
                        'Contribution' => $contribution['name'] ?? 'Other Contribution',
                        'Code' => $contribution['code'] ?? 'N/A',
                        'Category' => ucfirst($contribution['category'] ?? 'general'),
                        'Employees Affected' => 0,
                        'Total Amount' => 0,
                    ];
                }

                $rows[$key]['Employees Affected']++;
                $rows[$key]['Total Amount'] += (float) ($contribution['amount'] ?? 0);
            }
        }

        $this->data = collect($rows)
            ->sortByDesc('Total Amount')
            ->values()
            ->all();

        return $this;
    }

    /**
     * Export to Excel
     */
   public function toExcel($filename)
{
    $data = $this->normalizeDataForExport($this->data);

    // Determine if data is a collection of rows or a single row
    $isMultiRow = isset($data[0]) && is_array($data[0]);

    $export = new class($data, $isMultiRow) implements FromArray, WithHeadings {
        protected $data;
        protected $isMultiRow;

        public function __construct($data, $isMultiRow)
        {
            $this->data = $data;
            $this->isMultiRow = $isMultiRow;
        }

        public function array(): array
        {
            if (empty($this->data)) {
                return [];
            }

            if ($this->isMultiRow) {
                return $this->data;
            }

            // Convert single associative array to array of rows
            return [$this->data];
        }

        public function headings(): array
        {
            if (empty($this->data)) {
                return [];
            }

            if ($this->isMultiRow) {
                return array_keys($this->data[0]);
            }

            return array_keys($this->data);
        }
    };

    return Excel::download($export, $filename . '.xlsx');
}

    /**
     * Export to CSV
     */
    public function toCsv($filename)
    {
        $data = $this->normalizeDataForExport($this->data);
        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            if (!empty($data)) {
                if (isset($data[0]) && is_array($data[0])) {
                    fputcsv($file, array_keys($data[0]));
                    foreach ($data as $row) {
                        fputcsv($file, $row);
                    }
                } else {
                    fputcsv($file, array_keys($data));
                    fputcsv($file, $data);
                }
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ]);
    }

    /**
     * Export to PDF
     */
    public function toPdf($filename, $title)
    {
        $data = $this->normalizeDataForExport($this->data);
        $pdf = PDF::loadView('reports.pdf-template', compact('data', 'title'));
        return $pdf->download($filename . '.pdf');
    }

    /**
     * Get data array
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * Get summary statistics
     */
    public function getSummary()
    {
        if (empty($this->data)) {
            return [];
        }

        $totals = [];
        $data = $this->normalizeDataForExport($this->data);
        $firstRow = $data[0] ?? [];

        if (is_array($firstRow)) {
            foreach ($data as $row) {
                if (!is_array($row)) {
                    continue;
                }

                foreach ($row as $key => $value) {
                    if (is_numeric($value)) {
                        $totals[$key] = ($totals[$key] ?? 0) + $value;
                    }
                }
            }
        }

        return [
            'total_records' => count($data),
            'totals' => $totals,
        ];
    }

    private function normalizeDataForExport($data): array
    {
        if ($data instanceof \Illuminate\Support\Collection) {
            return $data->values()->all();
        }

        if (!is_array($data)) {
            return [];
        }

        return array_is_list($data) ? $data : [$data];
    }

    /**
     * Generate dashboard widget data
     */
    public function getDashboardWidgets()
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        // Employee widget
        $employeeWidget = [
            'total_employees' => Employee::where('account_id', $this->accountId)->count(),
            'active_employees' => Employee::where('account_id', $this->accountId)
                ->where('employment_status', 'active')->count(),
            'new_this_month' => Employee::where('account_id', $this->accountId)
                ->whereMonth('hire_date', $now->month)
                ->whereYear('hire_date', $now->year)
                ->count(),
            'terminated_this_month' => Employee::where('account_id', $this->accountId)
                ->whereMonth('termination_date', $now->month)
                ->whereYear('termination_date', $now->year)
                ->count(),
        ];

        // Attendance widget
        $attendanceWidget = [
            'avg_attendance_rate' => round(Attendance::where('account_id', $this->accountId)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->whereIn('status', ['present', 'late'])
                ->count() / max(Attendance::where('account_id', $this->accountId)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->count(), 1) * 100, 1),
            'total_late_arrivals' => Attendance::where('account_id', $this->accountId)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->where('status', 'late')
                ->count(),
            'total_absent_days' => Attendance::where('account_id', $this->accountId)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->where('status', 'absent')
                ->count(),
        ];

        // Payroll widget
        $currentPayroll = PayrollRun::where('account_id', $this->accountId)
            ->whereYear('payroll_month', $now->year)
            ->whereMonth('payroll_month', $now->month)
            ->first();

        $payrollWidget = [
            'total_gross' => $currentPayroll->total_gross ?? 0,
            'total_net' => $currentPayroll->total_net ?? 0,
            'total_deductions' => $currentPayroll->total_deductions ?? 0,
            'employees_processed' => $currentPayroll->employee_count ?? 0,
        ];

        // Leave widget
        $leaveWidget = [
            'pending_requests' => LeaveApplication::where('account_id', $this->accountId)
                ->where('status', 'pending')->count(),
            'approved_this_month' => LeaveApplication::where('account_id', $this->accountId)
                ->where('status', 'approved')
                ->whereMonth('start_date', $now->month)
                ->whereYear('start_date', $now->year)
                ->count(),
            'total_days_taken' => LeaveApplication::where('account_id', $this->accountId)
                ->where('status', 'approved')
                ->whereYear('start_date', $now->year)
                ->sum('days_applied'),
        ];

        // Loan widget
        $loanWidget = [
            'active_loans' => Loan::where('account_id', $this->accountId)
                ->whereIn('status', ['approved', 'disbursed'])->count(),
            'total_outstanding' => Loan::where('account_id', $this->accountId)
                ->whereIn('status', ['approved', 'disbursed'])->sum('remaining_balance'),
            'total_loaned' => Loan::where('account_id', $this->accountId)
                ->whereIn('status', ['approved', 'disbursed', 'completed'])->sum('amount'),
            'defaulted_loans' => Loan::where('account_id', $this->accountId)
                ->where('status', 'defaulted')->count(),
        ];

        return [
            'employee' => $employeeWidget,
            'attendance' => $attendanceWidget,
            'payroll' => $payrollWidget,
            'leave' => $leaveWidget,
            'loan' => $loanWidget,
        ];
    }

    /**
     * Generate executive dashboard summary
     */
    public function getExecutiveDashboard()
    {
        $currentYear = Carbon::now()->year;
        $previousYear = $currentYear - 1;

        // Monthly payroll trends
        $monthlyPayroll = [];
        for ($i = 1; $i <= 12; $i++) {
            $payroll = PayrollRun::where('account_id', $this->accountId)
                ->whereYear('payroll_month', $currentYear)
                ->whereMonth('payroll_month', $i)
                ->first();

            $monthlyPayroll[$i] = [
                'month' => Carbon::create($currentYear, $i, 1)->format('M'),
                'gross' => $payroll->total_gross ?? 0,
                'net' => $payroll->total_net ?? 0,
                'deductions' => $payroll->total_deductions ?? 0,
                'employees' => $payroll->employee_count ?? 0,
            ];
        }

        // Department cost analysis
        $departmentCosts = DB::table('employee_payrolls')
            ->join('payroll_runs', 'employee_payrolls.payroll_run_id', '=', 'payroll_runs.id')
            ->join('employees', 'employee_payrolls.employee_id', '=', 'employees.id')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->where('payroll_runs.account_id', $this->accountId)
            ->whereYear('payroll_runs.payroll_month', $currentYear)
            ->select(
                'departments.name as department',
                DB::raw('SUM(employee_payrolls.gross_salary) as total_gross'),
                DB::raw('SUM(employee_payrolls.net_pay) as total_net'),
                DB::raw('COUNT(DISTINCT employees.id) as employee_count')
            )
            ->groupBy('departments.name')
            ->get();

        // Year-over-year comparison
        $currentYearTotal = PayrollRun::where('account_id', $this->accountId)
            ->whereYear('payroll_month', $currentYear)
            ->sum('total_net');

        $previousYearTotal = PayrollRun::where('account_id', $this->accountId)
            ->whereYear('payroll_month', $previousYear)
            ->sum('total_net');

        $growth = $previousYearTotal > 0
            ? round((($currentYearTotal - $previousYearTotal) / $previousYearTotal) * 100, 1)
            : 0;

        return [
            'monthly_payroll' => $monthlyPayroll,
            'department_costs' => $departmentCosts,
            'year_over_year' => [
                'current_year' => $currentYear,
                'previous_year' => $previousYear,
                'current_total' => $currentYearTotal,
                'previous_total' => $previousYearTotal,
                'growth_percentage' => $growth,
                'growth_amount' => $currentYearTotal - $previousYearTotal,
            ],
            'top_earning_employees' => $this->getTopEarningEmployees($currentYear),
            'top_deducted_employees' => $this->getTopDeductedEmployees($currentYear),
        ];
    }

    private function getTopEarningEmployees($year)
    {
        return EmployeePayroll::with('employee')
            ->whereHas('payrollRun', function($q) use ($year) {
                $q->whereYear('payroll_month', $year);
            })
            ->select('employee_id', DB::raw('SUM(gross_salary) as total_earnings'))
            ->groupBy('employee_id')
            ->orderBy('total_earnings', 'desc')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return [
                    'employee_code' => $item->employee->employee_code,
                    'employee_name' => $item->employee->full_name,
                    'total_earnings' => $item->total_earnings,
                ];
            });
    }

    private function getTopDeductedEmployees($year)
    {
        return EmployeePayroll::with('employee')
            ->whereHas('payrollRun', function($q) use ($year) {
                $q->whereYear('payroll_month', $year);
            })
            ->select('employee_id', DB::raw('SUM(total_deductions) as total_deductions'))
            ->groupBy('employee_id')
            ->orderBy('total_deductions', 'desc')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return [
                    'employee_code' => $item->employee->employee_code,
                    'employee_name' => $item->employee->full_name,
                    'total_deductions' => $item->total_deductions,
                ];
            });
    }

    /**
 * Export to Excel
 */

}
