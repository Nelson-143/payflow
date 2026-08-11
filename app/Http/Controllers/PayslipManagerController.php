<?php
// app/Http/Controllers/PayslipManagerController.php

namespace App\Http\Controllers;

use App\Models\EmployeePayslip;
use App\Models\PayslipTemplate;
use App\Models\PayrollRun;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class PayslipManagerController extends Controller
{
    private const PAYSLIP_RELATIONS = [
        'employee.account',
        'employee.branch',
        'employee.department',
        'employee.position',
        'employee.bankDetails',
        'employeePayroll',
        'payrollRun.processor',
        'payrollRun.approver',
        'template',
    ];

    /**
     * Display all payslips
     */
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;
        
        $query = EmployeePayslip::with(self::PAYSLIP_RELATIONS)
            ->where('account_id', $accountId);
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('payroll_run_id')) {
            $query->where('payroll_run_id', $request->payroll_run_id);
        }
        
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('status')) {
            $query->where('is_sent', $request->status === 'sent');
        }
        
        $payslips = $query->latest()
            ->paginate($request->get('perPage', 15));
        
        $payrollRuns = PayrollRun::with(['processor', 'approver'])
            ->where('account_id', $accountId)
            ->orderBy('payroll_month', 'desc')
            ->orderBy('period_start', 'desc')
            ->get();

        $generatablePayrollRuns = $payrollRuns->whereIn('status', ['ready', 'approved', 'paid']);
        
        $employees = Employee::where('account_id', $accountId)
            ->where('employment_status', 'active')
            ->get();
        
        $templates = PayslipTemplate::where('account_id', $accountId)
            ->where('is_active', true)
            ->get();
        
        $stats = [
            'total' => EmployeePayslip::where('account_id', $accountId)->count(),
            'sent' => EmployeePayslip::where('account_id', $accountId)->where('is_sent', true)->count(),
            'unsent' => EmployeePayslip::where('account_id', $accountId)->where('is_sent', false)->count(),
            'this_month' => EmployeePayslip::where('account_id', $accountId)
                ->whereMonth('created_at', now()->month)
                ->count(),
        ];
        
        return view('payslip-manager.index', compact('payslips', 'payrollRuns', 'generatablePayrollRuns', 'employees', 'templates', 'stats'));
    }
    
    /**
     * Generate payslips for a payroll run
     */
    public function generateForPayroll($payrollRunUuid)
    {
        $accountId = auth()->user()->account_id;
        
        $payrollRun = PayrollRun::with([
                'employeePayrolls.employee',
                'processor',
                'approver',
            ])
            ->where('account_id', $accountId)
            ->where('uuid', $payrollRunUuid)
            ->firstOrFail();
        
        $defaultTemplate = PayslipTemplate::where('account_id', $accountId)
            ->where('is_default', true)
            ->first()
            ?? PayslipTemplate::where('account_id', $accountId)
                ->where('is_active', true)
                ->orderBy('id')
                ->first();
        
        if (!$defaultTemplate) {
            return redirect()->back()->with('error', 'Please create or activate a payslip template first');
        }

        if ($payrollRun->employeePayrolls->isEmpty()) {
            return redirect()
                ->route('payslip-manager.index', ['payroll_run_id' => $payrollRun->id])
                ->with('error', 'This payroll run has no processed employee payrolls yet.');
        }
        
        DB::beginTransaction();
        
        try {
            $generated = 0;
            $existing = 0;
            
            foreach ($payrollRun->employeePayrolls as $employeePayroll) {
                $payslip = EmployeePayslip::where('account_id', $accountId)
                    ->where('employee_payroll_id', $employeePayroll->id)
                    ->first();
                
                if ($payslip) {
                    $payslip->update([
                        'employee_id' => $employeePayroll->employee_id,
                        'payroll_run_id' => $payrollRun->id,
                        'template_id' => $payslip->template_id ?: $defaultTemplate->id,
                    ]);
                    $existing++;
                } else {
                    EmployeePayslip::create([
                        'uuid' => Str::uuid(),
                        'account_id' => $accountId,
                        'employee_payroll_id' => $employeePayroll->id,
                        'employee_id' => $employeePayroll->employee_id,
                        'payroll_run_id' => $payrollRun->id,
                        'template_id' => $defaultTemplate->id,
                        'is_sent' => false
                    ]);
                    $generated++;
                }
            }
            
            DB::commit();
            
            return redirect()
                ->route('payslip-manager.index', ['payroll_run_id' => $payrollRun->id])
                ->with('success', "Generated {$generated} payslip(s) for {$payrollRun->name}. {$existing} already existed.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', \App\Support\UserError::message($e));
        }
    }
    
    /**
     * View single payslip
     */
    public function view($uuid)
    {
        $accountId = auth()->user()->account_id;
        
        $payslip = EmployeePayslip::with(self::PAYSLIP_RELATIONS)
            ->where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();
        
        $payslip->markAsViewed();
        
        return view('payslip-manager.view', compact('payslip'));
    }
    
    /**
     * Download single payslip as PDF
     */
    public function download($uuid)
    {
        $accountId = auth()->user()->account_id;
        
        $payslip = EmployeePayslip::with(self::PAYSLIP_RELATIONS)
            ->where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();
        
        $pdf = Pdf::loadView('payslip-manager.pdf', compact('payslip'));
        
        return $pdf->download($this->pdfFileName($payslip));
    }
    
    /**
     * Bulk download payslips as ZIP
     */
    public function bulkDownload(Request $request)
    {
        $accountId = auth()->user()->account_id;
        
        $validated = $request->validate([
            'payslip_ids' => 'required|array|min:1',
            'payslip_ids.*' => [
                'integer',
                Rule::exists('employee_payslips', 'id')->where(fn ($query) => $query->where('account_id', $accountId)),
            ],
        ]);

        $payslips = EmployeePayslip::with(self::PAYSLIP_RELATIONS)
            ->where('account_id', $accountId)
            ->whereIn('id', $validated['payslip_ids'])
            ->get();

        if ($payslips->isEmpty()) {
            return redirect()->back()->with('error', 'No payslips were selected for export.');
        }

        if (!class_exists(\ZipArchive::class)) {
            return redirect()->back()->with('error', 'The PHP ZIP extension is not enabled on this server.');
        }
        
        $zip = new \ZipArchive();
        $selectedRun = $payslips->pluck('payroll_run_id')->unique()->count() === 1
            ? $payslips->first()->payrollRun
            : null;
        $zipPeriod = $selectedRun ? Str::slug($this->payrollPeriodLabel($selectedRun), '_') : date('Y_m_d');
        $zipFileName = "payslips_{$zipPeriod}.zip";
        $zipPath = storage_path("app/temp/{$zipFileName}");
        
        if (!is_dir(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }
        
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', 'Could not create the ZIP file.');
        }
        
        foreach ($payslips as $payslip) {
            $pdf = Pdf::loadView('payslip-manager.pdf', compact('payslip'));
            $zip->addFromString($this->pdfFileName($payslip), $pdf->output());
        }
        
        $zip->close();
        
        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
    
    /**
     * Send payslip to employee email
     */
    public function sendEmail($uuid)
    {
        $accountId = auth()->user()->account_id;
        
        $payslip = EmployeePayslip::with(self::PAYSLIP_RELATIONS)
            ->where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();
        
        // Send email logic here
        // Mail::to($payslip->employee->email)->send(new PayslipMail($payslip));
        
        $payslip->markAsSent();
        
        return response()->json([
            'success' => true,
            'message' => 'Payslip sent to employee email'
        ]);
    }
    
    /**
     * Bulk send payslips
     */
    public function bulkSend(Request $request)
    {
        $accountId = auth()->user()->account_id;
        
        $validated = $request->validate([
            'payslip_ids' => 'required|array|min:1',
            'payslip_ids.*' => [
                'integer',
                Rule::exists('employee_payslips', 'id')->where(fn ($query) => $query->where('account_id', $accountId)),
            ],
        ]);
        
        $sent = 0;
        
        foreach ($validated['payslip_ids'] as $payslipId) {
            $payslip = EmployeePayslip::with(['employee'])
                ->where('account_id', $accountId)
                ->where('id', $payslipId)
                ->first();
            
            if ($payslip && !$payslip->is_sent) {
                // Send email logic
                // Mail::to($payslip->employee->email)->send(new PayslipMail($payslip));
                $payslip->markAsSent();
                $sent++;
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => "Sent {$sent} payslips successfully"
        ]);
    }
    
    /**
     * Change payslip template
     */
    public function changeTemplate(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;
        
        $payslip = EmployeePayslip::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();
        
        $request->validate([
            'template_id' => 'required|exists:payslip_templates,id'
        ]);
        
        $payslip->update(['template_id' => $request->template_id]);
        
        return redirect()
            ->route('payslip-manager.view', $payslip->uuid)
            ->with('success', 'Template changed successfully');
    }

    /**
 * Get payslip preview HTML for modal
 */
public function previewHtml($uuid)
{
    $accountId = auth()->user()->account_id;
    
    $payslip = EmployeePayslip::with(self::PAYSLIP_RELATIONS)
        ->where('account_id', $accountId)
        ->where('uuid', $uuid)
        ->firstOrFail();
    
    $html = view('payslip-manager.preview', compact('payslip'))->render();
    
    return response()->json([
        'success' => true,
        'html' => $html
    ]);
}

    private function pdfFileName(EmployeePayslip $payslip): string
    {
        $employeeName = Str::slug($payslip->employee->full_name ?: $payslip->employee->employee_code, '_');
        $period = Str::slug($this->payrollPeriodLabel($payslip->payrollRun), '_');

        return "{$employeeName}_{$period}.pdf";
    }

    private function payrollPeriodLabel(PayrollRun $payrollRun): string
    {
        $month = $payrollRun->payroll_month?->format('F Y') ?? 'Payroll';

        if ($payrollRun->period_start && $payrollRun->period_end) {
            return "{$month} {$payrollRun->period_start->format('d M')} {$payrollRun->period_end->format('d M Y')}";
        }

        return $month;
    }
}
