<?php
// app/Http/Controllers/Dashboards/DashboardController.php

namespace App\Http\Controllers\Dashboards;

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
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        // Date helpers
        $today = Carbon::today();
        $currentMonth = Carbon::now()->startOfMonth();
        $currentYear = Carbon::now()->year;

        // Motivational quotes
        $motivations = [
            'You got this! 💪', 'Keep pushing! 🚀', 'Stay focused! 🎯',
            'You are doing great! 🌟', 'Keep going! 🏃‍♂️', 'Believe in yourself! 🙌',
            'Stay motivated! 🔥', 'You are strong! 💪', 'Keep shining! ✨',
            'Never give up! 🚀', 'You are a Champion! 😎', 'Stay positive! 😊',
            'Dream big! 🌈', 'You can do it! 🙌', 'Stay awesome! 🦸‍♂️',
        ];
        $motivation = $motivations[array_rand($motivations)];

        try {
            // ==========================================
            // 👥 EMPLOYEE STATISTICS (View expects these keys)
            // ==========================================
            $employeeStats = [
                'total' => Employee::where('account_id', $accountId)
                    ->count(),
                'active' => Employee::where('account_id', $accountId)
                    ->where('employment_status', 'active')
                    ->count(),
                'new_this_month' => Employee::where('account_id', $accountId)
                    ->whereMonth('hire_date', $currentMonth->month)
                    ->whereYear('hire_date', $currentYear)
                    ->count(),
                'on_leave' => Employee::where('account_id', $accountId)
                    ->where('employment_status', 'on_leave')
                    ->count(),
                'terminated' => Employee::where('account_id', $accountId)
                    ->where('employment_status', 'terminated')
                    ->count(),
                'suspended' => Employee::where('account_id', $accountId)
                    ->where('employment_status', 'suspended')
                    ->count(),
            ];

            // ==========================================
            // ✅ TODAY'S ATTENDANCE (View expects these keys)
            // ==========================================
            $todayAttendance = Attendance::where('account_id', $accountId)
                ->whereDate('date', $today)
                ->get();

            $activeEmployees = $employeeStats['active'];
            $attendanceStats = [
                'present' => $todayAttendance->whereIn('status', ['present', 'late'])->count(),
                'absent' => $todayAttendance->where('status', 'absent')->count(),
                'late' => $todayAttendance->where('status', 'late')->count(),
                'half_day' => $todayAttendance->where('status', 'half_day')->count(),
                'on_leave' => $todayAttendance->where('status', 'leave')->count(),
                'holiday' => $todayAttendance->where('status', 'holiday')->count(),
                'not_marked' => max(0, $activeEmployees - $todayAttendance->count()),
                'attendance_rate' => $activeEmployees > 0
                    ? round(($todayAttendance->whereIn('status', ['present', 'late'])->count() / $activeEmployees) * 100, 1)
                    : 0,
            ];

            // ==========================================
            // 💰 PAYROLL SUMMARY (View expects these keys)
            // ==========================================
            $currentPayroll = PayrollRun::where('account_id', $accountId)
                ->whereYear('payroll_month', $currentYear)
                ->whereMonth('payroll_month', $currentMonth->month)
                ->first();

            $payrollStats = $currentPayroll ? [
                'total_gross' => $currentPayroll->total_gross ?? 0,
                'total_deductions' => $currentPayroll->total_deductions ?? 0,
                'total_net' => $currentPayroll->total_net ?? 0,
                'employees_processed' => $currentPayroll->employee_count ?? 0,
                'status' => $currentPayroll->status,
                'payment_date' => $currentPayroll->payment_date,
            ] : [
                'total_gross' => 0, 'total_deductions' => 0, 'total_net' => 0,
                'employees_processed' => 0, 'status' => 'not_generated', 'payment_date' => null,
            ];

            // ==========================================
            // 🏖️ LEAVE SUMMARY (View expects these keys)
            // ==========================================
            $leaveStats = [
                'pending' => LeaveApplication::where('account_id', $accountId)
                    ->where('status', 'pending')
                    ->count(),
                'approved' => LeaveApplication::where('account_id', $accountId)
                    ->where('status', 'approved')
                    ->whereYear('start_date', $currentYear)
                    ->whereMonth('start_date', $currentMonth->month)
                    ->count(),
                'total_days' => LeaveApplication::where('account_id', $accountId)
                    ->where('status', 'approved')
                    ->whereYear('start_date', $currentYear)
                    ->whereMonth('start_date', $currentMonth->month)
                    ->sum('days_applied') ?? 0,
            ];

            $pendingLeaves = LeaveApplication::with(['employee', 'leaveType'])
                ->where('account_id', $accountId)
                ->where('status', 'pending')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            // ==========================================
            // 💳 LOAN & ADVANCE SUMMARY (View expects these keys)
            // ==========================================
            $loanStats = [
                'active_loans' => Loan::where('account_id', $accountId)
                    ->whereIn('status', ['approved', 'disbursed'])
                    ->count(),
                'total_outstanding' => Loan::where('account_id', $accountId)
                    ->whereIn('status', ['approved', 'disbursed'])
                    ->sum('remaining_balance') ?? 0,
                'pending_approvals' => Loan::where('account_id', $accountId)
                    ->where('status', 'pending')
                    ->count(),
            ];

            $advanceStats = [
                'active_advances' => SalaryAdvance::where('account_id', $accountId)
                    ->whereIn('status', ['approved', 'disbursed'])
                    ->count(),
                'total_outstanding' => SalaryAdvance::where('account_id', $accountId)
                    ->whereIn('status', ['approved', 'disbursed'])
                    ->sum('remaining_balance') ?? 0,
                'pending_approvals' => SalaryAdvance::where('account_id', $accountId)
                    ->where('status', 'pending')
                    ->count(),
            ];

            // ==========================================
            // ⏰ OVERTIME SUMMARY (View expects these keys)
            // ==========================================
            $overtimeStats = [
                'total_hours' => OvertimeRequest::where('account_id', $accountId)
                    ->where('status', 'approved')
                    ->whereYear('overtime_date', $currentYear)
                    ->whereMonth('overtime_date', $currentMonth->month)
                    ->sum('hours') ?? 0,
                'pending_approvals' => OvertimeRequest::where('account_id', $accountId)
                    ->where('status', 'pending')
                    ->count(),
                'auto_calculated' => OvertimeRequest::where('account_id', $accountId)
                    ->where('source', 'auto_calculated')
                    ->where('status', 'approved')
                    ->whereYear('overtime_date', $currentYear)
                    ->whereMonth('overtime_date', $currentMonth->month)
                    ->sum('hours') ?? 0,
                'manual_requests' => OvertimeRequest::where('account_id', $accountId)
                    ->where('source', 'manual_request')
                    ->where('status', 'approved')
                    ->whereYear('overtime_date', $currentYear)
                    ->whereMonth('overtime_date', $currentMonth->month)
                    ->sum('hours') ?? 0,
            ];

            // ==========================================
            // 📊 CHART DATA: Monthly Attendance (12 months)
            // ==========================================
            $attendanceChart = [];
            for ($i = 1; $i <= 12; $i++) {
                $monthStart = Carbon::create($currentYear, $i, 1);
                $monthEnd = $monthStart->copy()->endOfMonth();

                $count = Attendance::where('account_id', $accountId)
                    ->whereBetween('date', [$monthStart, $monthEnd])
                    ->whereIn('status', ['present', 'late'])
                    ->count();

                $attendanceChart[] = $count;
            }

            // ==========================================
            // 📊 CHART DATA: Monthly Payroll (12 months)
            // ==========================================
            $payrollChart = [];
            for ($i = 1; $i <= 12; $i++) {
                $monthStart = Carbon::create($currentYear, $i, 1);
                $monthEnd = $monthStart->copy()->endOfMonth();

                $sum = PayrollRun::where('account_id', $accountId)
                    ->whereBetween('payroll_month', [$monthStart, $monthEnd])
                    ->sum('total_net') ?? 0;

                $payrollChart[] = $sum;
            }

            // ==========================================
            // 🔄 RECENT ACTIVITIES (View expects: type, description, color, created_at)
            // ==========================================
            $recentActivities = collect();

            // Recent Attendance
            $recentAttendance = Attendance::with('employee')
                ->where('account_id', $accountId)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(fn($a) => [
                    'type' => 'attendance',
                    'description' => "{$a->employee?->full_name} marked {$a->status} on {$a->date?->format('d M')}",
                    'color' => match($a->status) {
                        'present' => 'success',
                        'late' => 'warning',
                        'absent' => 'danger',
                        'leave' => 'primary',
                        default => 'secondary',
                    },
                    'created_at' => $a->created_at,
                ]);
            $recentActivities = $recentActivities->merge($recentAttendance);

            // Recent Leave Applications
            $recentLeaves = LeaveApplication::with(['employee', 'leaveType'])
                ->where('account_id', $accountId)
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get()
                ->map(fn($l) => [
                    'type' => 'leave',
                    'description' => "{$l->employee?->full_name} applied for {$l->leaveType?->name} ({$l->days_applied} days)",
                    'color' => $l->status === 'approved' ? 'success' : ($l->status === 'pending' ? 'warning' : 'danger'),
                    'created_at' => $l->created_at,
                ]);
            $recentActivities = $recentActivities->merge($recentLeaves);

            // Recent Loans
            $recentLoans = Loan::with('employee')
                ->where('account_id', $accountId)
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get()
                ->map(fn($ln) => [
                    'type' => 'loan',
                    'description' => "{$ln->employee?->full_name} - " . number_format($ln->amount, 0),
                    'color' => $ln->status === 'approved' ? 'success' : ($ln->status === 'pending' ? 'warning' : 'secondary'),
                    'created_at' => $ln->created_at,
                ]);
            $recentActivities = $recentActivities->merge($recentLoans);

            // Sort & limit to 10 activities
            $recentActivities = $recentActivities
                ->sortByDesc('created_at')
                ->take(10)
                ->values();

            // ==========================================
            // 📦 RETURN VIEW (All variables match Blade expectations)
            // ==========================================
            return view('dashboard', compact(
                'motivation',
                'employeeStats',
                'attendanceStats',
                'payrollStats',
                'leaveStats',
                'pendingLeaves',
                'loanStats',
                'advanceStats',
                'overtimeStats',
                'attendanceChart',
                'payrollChart',
                'recentActivities',
                'today'
            ));

        } catch (\Exception $e) {
            Log::error('Dashboard load failed', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'account_id' => $accountId,
            ]);

            // Return view with safe defaults on error
            $safeStats = [
                'total' => 0, 'active' => 0, 'new_this_month' => 0, 'on_leave' => 0,
                'terminated' => 0, 'suspended' => 0,
            ];

            return view('dashboard', [
                'motivation' => $motivation,
                'employeeStats' => $safeStats,
                'attendanceStats' => [
                    'present' => 0, 'absent' => 0, 'late' => 0, 'half_day' => 0,
                    'on_leave' => 0, 'holiday' => 0, 'not_marked' => 0, 'attendance_rate' => 0,
                ],
                'payrollStats' => [
                    'total_gross' => 0, 'total_deductions' => 0, 'total_net' => 0,
                    'employees_processed' => 0, 'status' => 'not_generated', 'payment_date' => null,
                ],
                'leaveStats' => [
                    'pending' => 0, 'approved' => 0, 'total_days' => 0,
                ],
                'loanStats' => [
                    'active_loans' => 0, 'total_outstanding' => 0, 'pending_approvals' => 0,
                ],
                'advanceStats' => [
                    'active_advances' => 0, 'total_outstanding' => 0, 'pending_approvals' => 0,
                ],
                'overtimeStats' => [
                    'total_hours' => 0, 'pending_approvals' => 0, 'auto_calculated' => 0, 'manual_requests' => 0,
                ],
                'pendingLeaves' => collect(),
                'attendanceChart' => array_fill(0, 12, 0),
                'payrollChart' => array_fill(0, 12, 0),
                'recentActivities' => collect(),
                'today' => $today,
            ]);
        }
    }
}
