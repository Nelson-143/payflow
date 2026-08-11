<?php
// app/Http/Controllers/Portal/EmployeeDashboardController.php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\LeaveApplication;
use App\Models\Loan;
use App\Models\SalaryAdvance;
use App\Models\PayrollRun;
use App\Models\OvertimeRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeDashboardController extends Controller
{
    /**
     * Get employee with proper error handling.
     */
    private function getEmployeeOrRedirect()
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            // Redirect to admin dashboard with clear message
            return redirect()->route('dashboard')
                ->with('error', 'Your account is not linked to an employee profile. Please contact HR.');
        }

        return $employee;
    }

    /**
     * Employee Portal Dashboard.
     */
    public function index()
    {
        $user = Auth::user();

    // Use the relationship we just added
    $employee = $user->employee;

    if (!$employee) {
        // Check if user has admin access
        if (method_exists($user, 'hasRole') && $user->hasAnyRole(['Super Admin', 'Account Owner', 'Admin']) ||
            in_array(strtolower($user->role ?? ''), ['superadmin', 'super admin', 'admin'])) {
            return redirect()->route('dashboard')
                ->with('info', 'Your employee profile is not set up yet. Please contact HR.');
        }

        // For regular users without employee record
        return redirect()->route('dashboard')
            ->with('error', 'Employee profile not found. Please contact support.');
    }

        $employee = $user->employee;

        // Get current month statistics
        $currentMonth = Carbon::now();
        $currentYear = $currentMonth->year;
        $currentMonthNum = $currentMonth->month;

        // Attendance Summary for current month
        $attendanceSummary = Attendance::where('employee_id', $employee->id)
            ->whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonthNum)
            ->get();

        $attendanceStats = [
            'present' => $attendanceSummary->whereIn('status', ['present', 'late'])->count(),
            'absent' => $attendanceSummary->where('status', 'absent')->count(),
            'late' => $attendanceSummary->where('status', 'late')->count(),
            'leave' => $attendanceSummary->where('status', 'leave')->count(),
            'total_days' => $attendanceSummary->count(),
            'attendance_rate' => $attendanceSummary->count() > 0
                ? round(($attendanceSummary->whereIn('status', ['present', 'late'])->count() / $attendanceSummary->count()) * 100, 1)
                : 0
        ];

        // Leave Summary
        $leaveStats = [
            'pending' => LeaveApplication::where('employee_id', $employee->id)->where('status', 'pending')->count(),
            'approved' => LeaveApplication::where('employee_id', $employee->id)->where('status', 'approved')->count(),
            'total_days_taken' => LeaveApplication::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->whereYear('start_date', $currentYear)
                ->sum('days_applied'),
        ];

        // Loan Summary
        $loanStats = [
            'active' => Loan::where('employee_id', $employee->id)
                ->whereIn('status', ['approved', 'disbursed'])
                ->count(),
            'total_outstanding' => Loan::where('employee_id', $employee->id)
                ->whereIn('status', ['approved', 'disbursed'])
                ->sum('remaining_balance'),
            'monthly_deduction' => Loan::where('employee_id', $employee->id)
                ->whereIn('status', ['approved', 'disbursed'])
                ->sum('monthly_installment'),
        ];

        // Salary Advance Summary
        $advanceStats = [
            'active' => SalaryAdvance::where('employee_id', $employee->id)
                ->whereIn('status', ['approved', 'disbursed'])
                ->count(),
            'total_outstanding' => SalaryAdvance::where('employee_id', $employee->id)
                ->whereIn('status', ['approved', 'disbursed'])
                ->sum('remaining_balance'),
        ];

        // Recent Payroll (Last 3 months)
        try {
            $recentPayrolls = PayrollRun::whereHas('employeePayrolls', function($q) use ($employee) {
                    $q->where('employee_id', $employee->id);
                })
                ->with('employeePayrolls')
                ->orderBy('payroll_month', 'desc')
                ->limit(3)
                ->get()
                ->map(function($payroll) use ($employee) {
                    $employeePayroll = $payroll->employeePayrolls->firstWhere('employee_id', $employee->id);
                    return [
                        'month' => $payroll->payroll_month->format('F Y'),
                        'gross' => $employeePayroll->total_earnings ?? 0,
                        'deductions' => $employeePayroll->total_deductions ?? 0,
                        'net' => $employeePayroll->net_pay ?? 0,
                        'status' => $payroll->status,
                    ];
                });
        } catch (\Exception $e) {
            $recentPayrolls = collect();
        }

        // Upcoming Leave Requests
        $upcomingLeaves = LeaveApplication::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where('start_date', '>=', Carbon::now())
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        // Recent Attendance (Last 10 days)
        $recentAttendance = Attendance::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        // Overtime Summary
        $overtimeStats = [
            'total_hours' => OvertimeRequest::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->whereYear('overtime_date', $currentYear)
                ->whereMonth('overtime_date', $currentMonthNum)
                ->sum('hours'),
            'pending' => OvertimeRequest::where('employee_id', $employee->id)
                ->where('status', 'pending')
                ->count(),
        ];

        // Upcoming Birthdays (Company wide - simple)
        $upcomingBirthdays = Employee::where('account_id', $employee->account_id)
            ->whereMonth('date_of_birth', '>=', Carbon::now()->month)
            ->whereDay('date_of_birth', '>=', Carbon::now()->day)
            ->limit(5)
            ->get(['first_name', 'last_name', 'date_of_birth']);

        return view('portal.dashboard', compact(
            'employee',
            'attendanceStats',
            'leaveStats',
            'loanStats',
            'advanceStats',
            'recentPayrolls',
            'upcomingLeaves',
            'recentAttendance',
            'overtimeStats',
            'upcomingBirthdays'
        ));
    }

    /**
     * Employee Profile Page.
     */
    public function profile()
    {
        $user = Auth::user();

        // CHANGED: Redirect to dashboard instead of back() to avoid loop
        if (!$user->employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found. Please contact HR.');
        }

        $employee = $user->employee;
        $employee->load(['branch', 'department', 'position', 'contacts', 'addresses', 'bankDetails']);

        return view('portal.profile', compact('employee'));
    }

    /**
     * Update Employee Profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // CHANGED: Redirect to dashboard instead of back()
        if (!$user->employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found.');
        }

        $employee = $user->employee;

        $request->validate([
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string',
            'emergency_contact_phone' => 'nullable|string',
        ]);

        // Update employee
        $employee->phone = $request->phone;
        $employee->save();

        // Update or create address
        if ($request->address) {
            $employee->addresses()->updateOrCreate(
                ['type' => 'residential'],
                ['address' => $request->address]
            );
        }

        // Update or create emergency contact
        if ($request->emergency_contact_name || $request->emergency_contact_phone) {
            $employee->contacts()->updateOrCreate(
                ['type' => 'emergency'],
                [
                    'name' => $request->emergency_contact_name,
                    'value' => $request->emergency_contact_phone,
                ]
            );
        }

        return redirect()->route('portal.profile')->with('success', 'Profile updated successfully.');
    }

    /**
     * Change Employee Password.
     */
    public function changePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ]);

        // update password (keep using direct query to avoid IDE warnings if model methods are not recognized)
        \App\Models\User::where('id', $user->id)->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        return redirect()->route('portal.profile')->with('success', 'Password changed successfully.');
    }

    /**
     * Employee Salary Breakdown Page.
     */
    public function salaryBreakdown(Request $request)
    {
        $user = Auth::user();

        // CHANGED: Redirect to dashboard instead of back()
        if (!$user->employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found.');
        }

        $employee = $user->employee;

        $payrollDate = $request->payroll_date ? Carbon::parse($request->payroll_date) : Carbon::now();

        // Get active salary structures
        $salaryStructures = $employee->activeSalaryStructures($payrollDate)
            ->with('salaryComponent')
            ->get();

        $basicSalary = 0;
        $allowances = [];
        $grossSalary = 0;

        foreach ($salaryStructures as $structure) {
            $amount = $structure->amount;
            $component = $structure->salaryComponent;

            if (!$component) {
                continue;
            }

            if ($component->component_type === 'basic') {
                $basicSalary = $amount;
                $grossSalary += $amount;
            } elseif ($component->component_type === 'allowance') {
                $allowances[] = [
                    'name' => $component->name,
                    'amount' => $amount,
                    'is_taxable' => $component->is_taxable,
                ];
                $grossSalary += $amount;
            }
        }

        // Get deductions (will be calculated from payroll items)
        // For now, show from latest payroll if available
        $latestPayroll = PayrollRun::whereHas('employeePayrolls', function($q) use ($employee) {
                $q->where('employee_id', $employee->id);
            })
            ->with('employeePayrolls')
            ->orderBy('payroll_month', 'desc')
            ->first();

        $deductions = [];
        $netSalary = $grossSalary;

        if ($latestPayroll) {
            $employeePayroll = $latestPayroll->employeePayrolls->firstWhere('employee_id', $employee->id);
            if ($employeePayroll) {
                $deductions = [
                    'total_deductions' => $employeePayroll->total_deductions ?? 0,
                    'net_pay' => $employeePayroll->net_pay ?? $grossSalary,
                    'paye' => data_get($employeePayroll, 'tax_details.paye', 0),
                    'nssf' => data_get($employeePayroll, 'social_security_details.nssf', 0),
                    'loan' => $employeePayroll->loan_deductions ?? 0,
                ];
                $netSalary = $employeePayroll->net_pay ?? $grossSalary;
            }
        }

        return view('portal.salary-breakdown', compact(
            'employee',
            'basicSalary',
            'allowances',
            'grossSalary',
            'deductions',
            'netSalary',
            'payrollDate'
        ));
    }

    /**
     * Employee Leave Requests Page.
     */
    public function leaveRequests(Request $request)
    {
        $user = Auth::user();

        // CHANGED: Redirect to dashboard instead of back()
        if (!$user->employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found.');
        }

        $employee = $user->employee;

        $query = LeaveApplication::with('leaveType')
            ->where('employee_id', $employee->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leaveRequests = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('perPage', 10));

        // Get leave balances
        $leaveBalances = $employee->leaveBalances()
            ->with('leaveType')
            ->get();

        // Get all available leave types for this account
        $leaveTypes = \App\Models\LeaveType::where('account_id', $employee->account_id)->get();

        return view('portal.leave-requests', compact('employee', 'leaveRequests', 'leaveBalances', 'leaveTypes'));
    }

    /**
     * Create Leave Request.
     */
    public function createLeaveRequest(Request $request)
    {
        $user = Auth::user();

        // CHANGED: Redirect to dashboard instead of back()
        if (!$user->employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found.');
        }

        $employee = $user->employee;

        $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $daysApplied = $startDate->diffInDays($endDate) + 1;

        // Get leave type
        $leaveType = \App\Models\LeaveType::findOrFail($request->leave_type_id);

        // Check leave balance
        $leaveBalance = $employee->leaveBalances()
            ->where('leave_type_id', $request->leave_type_id)
            ->where('year', Carbon::now()->year)
            ->first();

        $availableDays = $leaveBalance ? $leaveBalance->remaining_days : $leaveType->days_per_year;

        if ($availableDays < $daysApplied) {
            return redirect()->back()->with('error', "Insufficient leave balance. Available: {$availableDays} days");
        }

        LeaveApplication::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'account_id' => $employee->account_id,
            'employee_id' => $employee->id,
            'leave_type_id' => $request->leave_type_id,
            'application_date' => now(),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'days_applied' => $daysApplied,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->route('portal.leave-requests')->with('success', 'Leave request submitted successfully.');
    }

    /**
     * Cancel Leave Request.
     */
    public function cancelLeaveRequest($uuid)
    {
        $user = Auth::user();

        // CHANGED: Redirect to dashboard instead of back()
        if (!$user->employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found.');
        }

        $employee = $user->employee;

        $leaveRequest = LeaveApplication::where('employee_id', $employee->id)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($leaveRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending leave requests can be cancelled.');
        }

        $leaveRequest->update(['status' => 'cancelled']);

        return redirect()->route('portal.leave-requests')->with('success', 'Leave request cancelled successfully.');
    }

    /**
     * Employee Attendance Page.
     */
    public function attendance(Request $request)
    {
        $user = Auth::user();

        // CHANGED: Redirect to dashboard instead of back()
        if (!$user->employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found.');
        }

        $employee = $user->employee;

        $dateFrom = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->startOfMonth();
        $dateTo = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now();

        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->orderBy('date', 'desc')
            ->paginate($request->get('perPage', 15));

        $summary = [
            'present' => Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$dateFrom, $dateTo])
                ->whereIn('status', ['present', 'late'])
                ->count(),
            'absent' => Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$dateFrom, $dateTo])
                ->where('status', 'absent')
                ->count(),
            'late' => Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$dateFrom, $dateTo])
                ->where('status', 'late')
                ->count(),
            'leave' => Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$dateFrom, $dateTo])
                ->where('status', 'leave')
                ->count(),
        ];

        return view('portal.attendance', compact('employee', 'attendances', 'summary', 'dateFrom', 'dateTo'));
    }

    /**
     * Employee Loans Page.
     */
    public function loans(Request $request)
    {
        $user = Auth::user();

        // CHANGED: Redirect to dashboard instead of back()
        if (!$user->employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found.');
        }

        $employee = $user->employee;

        $loans = Loan::where('employee_id', $employee->id)
            ->with('loanType')
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('perPage', 10));

        $totalOutstanding = Loan::where('employee_id', $employee->id)
            ->whereIn('status', ['approved', 'disbursed'])
            ->sum('remaining_balance');

        return view('portal.loans', compact('employee', 'loans', 'totalOutstanding'));
    }

    /**
     * Employee Payslips Page.
     */
    public function payslips(Request $request)
    {
        $user = Auth::user();

        // CHANGED: Redirect to dashboard instead of back()
        if (!$user->employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found.');
        }

        $employee = $user->employee;

        $payslips = PayrollRun::whereHas('employeePayrolls', function($q) use ($employee) {
                $q->where('employee_id', $employee->id);
            })
            ->with(['employeePayrolls' => function($q) use ($employee) {
                $q->where('employee_id', $employee->id);
            }])
            ->orderBy('payroll_month', 'desc')
            ->paginate($request->get('perPage', 12));

        return view('portal.payslips', compact('employee', 'payslips'));
    }

    /**
     * View Single Payslip.
     */
    public function viewPayslip($uuid)
    {
        $user = Auth::user();

        if (!$user->employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found.');
        }

        $employee = $user->employee;

        // Check if there's a generated payslip with a template
        $payslip = \App\Models\EmployeePayslip::with(['employeePayroll', 'payrollRun', 'template'])
            ->where('employee_id', $employee->id)
            ->whereHas('payrollRun', function($q) use ($uuid) {
                $q->where('uuid', $uuid);
            })
            ->first();

        if ($payslip) {
            $payslip->markAsViewed();
            return view('portal.payslip-custom', compact('payslip'));
        }

        // Fallback to legacy view if no EmployeePayslip record exists yet
        $payroll = PayrollRun::where('uuid', $uuid)
            ->with(['employeePayrolls' => function($q) use ($employee) {
                $q->where('employee_id', $employee->id);
            }])
            ->firstOrFail();

        $employeePayroll = $payroll->employeePayrolls->firstWhere('employee_id', $employee->id);

        if (!$employeePayroll) {
            return redirect()->route('portal.payslips')
                ->with('error', 'Payslip not found.');
        }

        // Legacy view fallback: build a $payslip object to reuse the shared customizable template.
        // IMPORTANT: the shared partial expects allowance/deduction breakdown arrays.
        // If these fields are not available in legacy models, it will fall back gracefully.
        $payslip = new \stdClass();
        $payslip->employee = $employee;
        $payslip->payrollRun = $payroll;
        $payslip->employeePayroll = $employeePayroll;
        $payslip->payslip_number = 'PS-' . $payroll->id . '-' . $employee->id;
        $payslip->created_at = now();

        $payslip->template = new \stdClass();
        $payslip->template->settings = [
            // TODO: later replace with real template settings (from template table / user-custom config)
            'primary_color' => '#1a2744',
            'company_name' => $employee->account->name ?? config('app.name', 'Company Name'),
            'company_address' => $employee->account->address ?? '',
            'company_logo' => $employee->account->logo
                ? asset('storage/accounts/logos/' . $employee->account->logo)
                : null,
            'currency' => 'TZS',
            'show_employer_contributions' => false,
            'show_bank_details' => true,
            'show_days_worked' => false,
            'show_amount_in_words' => false,
        ];

        // Normalize legacy employeePayroll into the shape expected by payslip-manager/preview.
        // Provide defaults if the legacy view doesn't have these properties populated.
        if (!isset($payslip->employeePayroll->allowance_breakdown)) {
            $payslip->employeePayroll->allowance_breakdown = [];
        }
        if (!isset($payslip->employeePayroll->deduction_breakdown)) {
            $payslip->employeePayroll->deduction_breakdown = [];
        }
        if (!isset($payslip->employeePayroll->employer_contributions)) {
            $payslip->employeePayroll->employer_contributions = [];
        }

        return view('portal.payslip-view', compact('payslip'));
    }
}
