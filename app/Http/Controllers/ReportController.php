<?php
// app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use App\Services\ReportService;
use App\Models\ReportTemplate;
use App\Models\ReportHistory;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Position;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\ReportSchedule;

class ReportController extends Controller
{
    /**
     * Report Dashboard
     */
    public function dashboard()
    {
        $accountId = auth()->user()->account_id;

        $filterOptions = $this->getFilterOptions($accountId);
        $reportCatalog = $this->reportCatalog();

        // Get saved report templates
        $favoriteReports = ReportTemplate::where('account_id', $accountId)
            ->where('is_favorite', true)
            ->get();

        $recentReports = ReportHistory::where('account_id', $accountId)
            ->where('user_id', auth()->id())
            ->orderBy('generated_at', 'desc')
            ->limit(10)
            ->get();

        // Get dashboard widgets - Create new instance with accountId
        $reportService = new ReportService($accountId);
        $widgets = $reportService->getDashboardWidgets();

        // Get executive summary
        $executiveSummary = $reportService->getExecutiveDashboard();

        return view('reports.dashboard', array_merge(
            compact('favoriteReports', 'recentReports', 'widgets', 'executiveSummary', 'reportCatalog'),
            $filterOptions
        ));
    }

    /**
     * Employee Report
     */
    public function employeeReport(Request $request)
    {
        $accountId = auth()->user()->account_id;
        $filterOptions = $this->getFilterOptions($accountId);

        $filters = $request->all();
        $filters['report_type'] = 'employee_list';

        $reportService = new ReportService($accountId, $filters);
        $data = $reportService->employeeListReport()->getData();
        $summary = $reportService->getSummary();

        $exportFormat = $request->get('export', 'html');

        if ($exportFormat === 'excel') {
            return $reportService->toExcel('employee_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'csv') {
            return $reportService->toCsv('employee_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'pdf') {
            return $reportService->toPdf('employee_report_' . date('Y-m-d'), 'Employee Report');
        }

        // Save to history
        $this->saveReportHistory($filters, $data);

        return view('reports.employee', array_merge(
            compact('data', 'summary', 'filters'),
            $filterOptions
        ));
    }

    /**
     * Attendance Report
     */
    public function attendanceReport(Request $request)
    {
        $accountId = auth()->user()->account_id;
        $filterOptions = $this->getFilterOptions($accountId);

        $filters = $request->all();
        $filters['report_type'] = 'attendance_summary';

        $reportService = new ReportService($accountId, $filters);
        $data = $reportService->attendanceSummaryReport()->getData();
        $summary = $reportService->getSummary();

        $exportFormat = $request->get('export', 'html');

        if ($exportFormat === 'excel') {
            return $reportService->toExcel('attendance_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'csv') {
            return $reportService->toCsv('attendance_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'pdf') {
            return $reportService->toPdf('attendance_report_' . date('Y-m-d'), 'Attendance Report');
        }

        $this->saveReportHistory($filters, $data);

        return view('reports.attendance', array_merge(
            compact('data', 'summary', 'filters'),
            $filterOptions
        ));
    }

    /**
     * Payroll Report
     */
    public function payrollReport(Request $request)
    {
        $accountId = auth()->user()->account_id;
        $filterOptions = $this->getFilterOptions($accountId);

        $filters = $request->all();
        $filters['report_type'] = 'payroll_summary';

        $reportService = new ReportService($accountId, $filters);
        $data = $reportService->payrollSummaryReport()->getData();
        $summary = $reportService->getSummary();

        $exportFormat = $request->get('export', 'html');

        if ($exportFormat === 'excel') {
            return $reportService->toExcel('payroll_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'csv') {
            return $reportService->toCsv('payroll_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'pdf') {
            return $reportService->toPdf('payroll_report_' . date('Y-m-d'), 'Payroll Report');
        }

        $this->saveReportHistory($filters, $data);

        return view('reports.payroll', array_merge(
            compact('data', 'summary', 'filters'),
            $filterOptions
        ));
    }

    /**
     * Leave Report
     */
    public function leaveReport(Request $request)
    {
        $accountId = auth()->user()->account_id;
        $filterOptions = $this->getFilterOptions($accountId);

        $filters = $request->all();
        $filters['report_type'] = 'leave_analysis';

        $reportService = new ReportService($accountId, $filters);
        $data = $reportService->leaveAnalysisReport()->getData();
        $summary = $reportService->getSummary();

        $exportFormat = $request->get('export', 'html');

        if ($exportFormat === 'excel') {
            return $reportService->toExcel('leave_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'csv') {
            return $reportService->toCsv('leave_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'pdf') {
            return $reportService->toPdf('leave_report_' . date('Y-m-d'), 'Leave Analysis Report');
        }

        $this->saveReportHistory($filters, $data);

        return view('reports.leave', array_merge(
            compact('data', 'summary', 'filters'),
            $filterOptions
        ));
    }

    /**
     * Loan Report
     */
    public function loanReport(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $filters = $request->all();
        $filters['report_type'] = 'loan_portfolio';

        $reportService = new ReportService($accountId, $filters);
        $data = $reportService->loanPortfolioReport()->getData();
        $summary = $reportService->getSummary();

        $exportFormat = $request->get('export', 'html');

        if ($exportFormat === 'excel') {
            return $reportService->toExcel('loan_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'csv') {
            return $reportService->toCsv('loan_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'pdf') {
            return $reportService->toPdf('loan_report_' . date('Y-m-d'), 'Loan Portfolio Report');
        }

        $this->saveReportHistory($filters, $data);

        return view('reports.loan', compact('data', 'summary', 'filters'));
    }

    /**
     * Deduction Report
     */
    public function deductionReport(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $filters = $request->all();
        $filters['report_type'] = 'deduction_analysis';

        $reportService = new ReportService($accountId, $filters);
        $data = $reportService->deductionAnalysisReport()->getData();
        $summary = $reportService->getSummary();

        $exportFormat = $request->get('export', 'html');

        if ($exportFormat === 'excel') {
            return $reportService->toExcel('deduction_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'csv') {
            return $reportService->toCsv('deduction_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'pdf') {
            return $reportService->toPdf('deduction_report_' . date('Y-m-d'), 'Deduction Analysis Report');
        }

        $this->saveReportHistory($filters, $data);

        return view('reports.deduction', compact('data', 'summary', 'filters'));
    }

    /**
     * Employer Cost Report
     */
    public function employerCostReport(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $filters = $request->all();
        $filters['report_type'] = 'employer_cost';

        $reportService = new ReportService($accountId, $filters);
        $data = $reportService->employerCostReport()->getData();
        $summary = $reportService->getSummary();

        $exportFormat = $request->get('export', 'html');

        if ($exportFormat === 'excel') {
            return $reportService->toExcel('employer_cost_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'csv') {
            return $reportService->toCsv('employer_cost_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'pdf') {
            return $reportService->toPdf('employer_cost_report_' . date('Y-m-d'), 'Employer Cost Report');
        }

        $this->saveReportHistory($filters, $data);

        return view('reports.employer-cost', compact('data', 'summary', 'filters'));
    }

    /**
     * Employer Contribution Report
     */
    public function contributionReport(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $filters = $request->all();
        $filters['report_type'] = 'contribution_analysis';

        $reportService = new ReportService($accountId, $filters);
        $data = $reportService->contributionAnalysisReport()->getData();
        $summary = $reportService->getSummary();

        $exportFormat = $request->get('export', 'html');

        if ($exportFormat === 'excel') {
            return $reportService->toExcel('contribution_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'csv') {
            return $reportService->toCsv('contribution_report_' . date('Y-m-d'));
        } elseif ($exportFormat === 'pdf') {
            return $reportService->toPdf('contribution_report_' . date('Y-m-d'), 'Contribution Analysis Report');
        }

        $this->saveReportHistory($filters, $data);

        return view('reports.contribution', compact('data', 'summary', 'filters'));
    }

    /**
     * Executive Dashboard
     */
    public function executiveDashboard()
    {
        $accountId = auth()->user()->account_id;

        $reportService = new ReportService($accountId);
        $data = $reportService->getExecutiveDashboard();

        return view('reports.executive-dashboard', compact('data'));
    }

    /**
     * Save report to history
     */
    private function saveReportHistory($filters, $data)
    {
        ReportHistory::create([
            'uuid' => Str::uuid(),
            'account_id' => auth()->user()->account_id,
            'user_id' => auth()->id(),
            'name' => $filters['report_type'] . '_' . now()->format('Y-m-d_H-i-s'),
            'type' => $filters['report_type'],
            'parameters' => $filters,
            'record_count' => count($data),
            'generated_at' => now(),
        ]);
    }

    /**
     * Common filter dropdown data used by report views.
     */
    private function getFilterOptions($accountId)
    {
        return [
            'branches' => Branch::where('account_id', $accountId)->orderBy('name')->get(),
            'departments' => Department::where('account_id', $accountId)->orderBy('name')->get(),
            'positions' => Position::where('account_id', $accountId)->orderBy('title')->get(),
            'employees' => Employee::where('account_id', $accountId)->orderBy('first_name')->orderBy('last_name')->get(),
        ];
    }

    /**
     * Single source for the report dashboard cards and saved-template categories.
     */
    private function reportCatalog(): array
    {
        return [
            [
                'key' => 'employee',
                'title' => 'Employee List',
                'description' => 'View all employees with details',
                'route' => 'reports.employee',
                'icon' => 'ti-users',
                'color' => 'bg-primary',
                'category' => 'Employee',
            ],
            [
                'key' => 'attendance',
                'title' => 'Attendance Report',
                'description' => 'Attendance summary by period',
                'route' => 'reports.attendance',
                'icon' => 'ti-calendar-check',
                'color' => 'bg-success',
                'category' => 'Attendance',
            ],
            [
                'key' => 'payroll',
                'title' => 'Payroll Summary',
                'description' => 'Monthly payroll breakdown',
                'route' => 'reports.payroll',
                'icon' => 'ti-coin',
                'color' => 'bg-warning',
                'category' => 'Payroll',
            ],
            [
                'key' => 'leave',
                'title' => 'Leave Analysis',
                'description' => 'Leave trends and balances',
                'route' => 'reports.leave',
                'icon' => 'ti-calendar-event',
                'color' => 'bg-info',
                'category' => 'Leave',
            ],
            [
                'key' => 'loan',
                'title' => 'Loan Portfolio',
                'description' => 'Active loans and repayments',
                'route' => 'reports.loan',
                'icon' => 'ti-credit-card',
                'color' => 'bg-danger',
                'category' => 'Loans',
            ],
            [
                'key' => 'deduction',
                'title' => 'Deduction Analysis',
                'description' => 'PAYE, NSSF, loans summary',
                'route' => 'reports.deduction',
                'icon' => 'ti-chart-bar',
                'color' => 'bg-secondary',
                'category' => 'Payroll',
            ],
            [
                'key' => 'contribution',
                'title' => 'Contribution Analysis',
                'description' => 'Employer contribution totals',
                'route' => 'reports.contribution',
                'icon' => 'ti-chart-donut',
                'color' => 'bg-teal',
                'category' => 'Payroll',
            ],
            [
                'key' => 'employer-cost',
                'title' => 'Employer Cost',
                'description' => 'Total employer contributions',
                'route' => 'reports.employer-cost',
                'icon' => 'ti-building',
                'color' => 'bg-purple',
                'category' => 'Payroll',
            ],
            [
                'key' => 'executive-dashboard',
                'title' => 'Executive Dashboard',
                'description' => 'Strategic business insights',
                'route' => 'reports.executive-dashboard',
                'icon' => 'ti-dashboard',
                'color' => 'bg-dark',
                'category' => 'Executive',
            ],
        ];
    }

    /**
     * Save report template
     */
    public function saveTemplate(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'type' => 'required|string',
            'config' => 'nullable|array',
            'filters' => 'nullable|array',
            'columns' => 'nullable|array',
        ]);

        $template = ReportTemplate::create([
            'uuid' => Str::uuid(),
            'account_id' => $accountId,
            'name' => $request->name,
            'category' => $request->category,
            'type' => $request->type,
            'config' => $request->config,
            'filters' => $request->filters,
            'columns' => $request->columns,
            'sorting' => $request->sorting,
            'is_favorite' => $request->boolean('is_favorite'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Report template saved successfully',
            'template' => $template
        ]);
    }

    /**
     * Load report template
     */
    public function loadTemplate($uuid)
    {
        $accountId = auth()->user()->account_id;

        $template = ReportTemplate::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        return response()->json($template);
    }

    /**
     * Delete report template
     */
    public function deleteTemplate($uuid)
    {
        $accountId = auth()->user()->account_id;

        $template = ReportTemplate::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        $template->delete();

        return response()->json([
            'success' => true,
            'message' => 'Report template deleted successfully'
        ]);
    }

    /**
     * Download saved report
     */
    public function downloadReport($uuid)
    {
        $accountId = auth()->user()->account_id;

        $report = ReportHistory::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if (!$report->file_path || !file_exists(storage_path('app/' . $report->file_path))) {
            return redirect()->back()->with('error', 'Report file not found');
        }

        return response()->download(storage_path('app/' . $report->file_path));
    }
}
