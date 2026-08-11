{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.tabler')

@section('title', 'Dashboard')

@section('content')
    {{-- Page Header --}}
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle text-muted">{{ __('Welcome back,') }}</div>
                    <h2 class="page-title mb-0">
                        <b>{{ Auth::user()->name }}</b>
                        <span class="text-muted ms-2 fs-5">{{ $motivation }}</span>
                    </h2>
                    <small class="text-muted">{{ __('Today is') }} {{ now()->format('l, F j, Y') }}</small>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <a href="{{ route('attendance.create', ['date' => now()->format('Y-m-d')]) }}" 
                           class="btn btn-primary d-none d-sm-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" 
                                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" 
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            {{ __('Mark Attendance') }}
                        </a>
                    </div>
                </div> 
            </div>
        </div>
    </div>

    {{-- Page Body --}}
    <div class="page-body">
        <div class="container-xl">
            
            {{-- Statistics Cards Row --}}
            <div class="row row-deck row-cards mb-4">
                
                {{-- Total Employees Card --}}
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="subheader">{{ __('Total Employees') }}</div>
                                <div class="ms-auto">
                                    <span class="badge bg-primary-lt text-primary">Active</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-baseline">
                                <div class="h1 mb-0 me-2">{{ $employeeStats['total'] ?? 0 }}</div>
                                <div class="text-muted small">
                                    <span class="text-success">↑</span> 
                                    {{ $employeeStats['new_this_month'] ?? 0 }} {{ __('this month') }}
                                </div>
                            </div>
                            
                            <div class="mt-3 pt-3 border-top">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="text-muted small">{{ __('On Leave') }}</div>
                                        <div class="fw-bold text-warning">{{ $employeeStats['on_leave'] ?? 0 }}</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-muted small">{{ __('Suspended') }}</div>
                                        <div class="fw-bold text-secondary">{{ $employeeStats['suspended'] ?? 0 }}</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-muted small">{{ __('Terminated') }}</div>
                                        <div class="fw-bold text-danger">{{ $employeeStats['terminated'] ?? 0 }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Today's Attendance Card --}}
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            @php
                                $attendanceRate = $attendanceStats['attendance_rate'] ?? 0;
                                $badgeColor = $attendanceRate >= 90 ? 'success' : ($attendanceRate >= 70 ? 'warning' : 'danger');
                            @endphp
                            <div class="d-flex align-items-center mb-2">
                                <div class="subheader">{{ __("Today's Attendance") }}</div>
                                <div class="ms-auto">
                                    <span class="badge bg-{{ $badgeColor }}-lt text-{{ $badgeColor }}">
                                        {{ $attendanceRate }}%
                                    </span>
                                </div>
                            </div>
                            <div class="h1 mb-0">{{ $attendanceStats['present'] ?? 0 }} 
                                <span class="text-muted fs-4">/ {{ $employeeStats['total'] }}</span>
                            </div>
                            <div class="text-muted small">{{ __('Present today') }}</div>
                            
                            <div class="mt-3">
                                <div class="progress progress-sm" style="height: 6px;">
                                    <div class="progress-bar bg-{{ $badgeColor }}" 
                                         style="width: {{ $attendanceRate }}%"></div>
                                </div>
                            </div>
                            
                            <div class="row mt-3 text-center small">
                                <div class="col-3">
                                    <span class="text-warning">●</span><br>
                                    <span class="text-muted">{{ __('Late') }}</span><br>
                                    <strong>{{ $attendanceStats['late'] ?? 0 }}</strong>
                                </div>
                                <div class="col-3">
                                    <span class="text-info">●</span><br>
                                    <span class="text-muted">{{ __('Half') }}</span><br>
                                    <strong>{{ $attendanceStats['half_day'] ?? 0 }}</strong>
                                </div>
                                <div class="col-3">
                                    <span class="text-primary">●</span><br>
                                    <span class="text-muted">{{ __('Leave') }}</span><br>
                                    <strong>{{ $attendanceStats['on_leave'] ?? 0 }}</strong>
                                </div>
                                <div class="col-3">
                                    <span class="text-danger">●</span><br>
                                    <span class="text-muted">{{ __('Absent') }}</span><br>
                                    <strong>{{ $attendanceStats['absent'] ?? 0 }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Payroll Card --}}
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="subheader">{{ __('Current Month Payroll') }}</div>
                                <div class="ms-auto">
                                    @if(isset($payrollStats['status']))
                                        @php
                                            $statusColor = match($payrollStats['status']) {
                                                'approved' => 'success',
                                                'processing' => 'warning',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $statusColor }}-lt text-{{ $statusColor }}">
                                            {{ ucfirst($payrollStats['status']) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="h1 mb-0">{{ number_format($payrollStats['total_net'] ?? 0, 0) }}</div>
                            <div class="text-muted small">{{ __('Total Net Pay') }}</div>
                            
                            <div class="mt-3 pt-3 border-top">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="text-muted small">{{ __('Gross') }}</div>
                                        <div class="fw-bold">{{ number_format($payrollStats['total_gross'] ?? 0, 0) }}</div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-muted small">{{ __('Deductions') }}</div>
                                        <div class="fw-bold text-danger">
                                            -{{ number_format($payrollStats['total_deductions'] ?? 0, 0) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Leave Requests Card --}}
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="subheader">{{ __('Leave Requests') }}</div>
                                <div class="ms-auto">
                                    @if(isset($leaveStats['pending']) && $leaveStats['pending'] > 0)
                                        <span class="badge bg-warning-lt text-warning">
                                            {{ $leaveStats['pending'] }} {{ __('Pending') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="h1 mb-0">{{ $leaveStats['approved'] ?? 0 }}</div>
                            <div class="text-muted small">{{ __('Approved this month') }}</div>
                            
                            <div class="mt-3 pt-3 border-top">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">{{ __('Total days taken:') }}</span>
                                    <strong>{{ $leaveStats['total_days'] ?? 0 }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Loans, Advances & Overtime Row --}}
            <div class="row row-deck row-cards mb-4">
                
                {{-- Loans & Advances Card --}}
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-muted" 
                                     width="24" height="24" viewBox="0 0 24 24" stroke-width="2" 
                                     stroke="currentColor" fill="none" stroke-linecap="round" 
                                     stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                                    <rect x="9" y="3" width="6" height="4" rx="2" />
                                    <line x1="12" y1="12" x2="12" y2="16" />
                                    <line x1="9" y1="14" x2="15" y2="14" />
                                </svg>
                                {{ __('Loans & Advances') }}
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                {{-- Active Loans --}}
                                <div class="col-sm-6">
                                    <div class="card bg-primary-lt border-0 mb-0">
                                        <div class="card-body py-3">
                                            <div class="subheader text-primary">{{ __('Active Loans') }}</div>
                                            <div class="h3 mb-0">{{ $loanStats['active_loans'] ?? 0 }}</div>
                                            <div class="text-muted small">
                                                {{ __('Outstanding:') }} 
                                                <strong>{{ number_format($loanStats['total_outstanding'] ?? 0, 2) }}</strong>
                                            </div>
                                            @if(($loanStats['pending_approvals'] ?? 0) > 0)
                                                <div class="mt-2">
                                                    <span class="badge bg-warning-lt text-warning">
                                                        {{ $loanStats['pending_approvals'] }} {{ __('pending') }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Salary Advances --}}
                                <div class="col-sm-6">
                                    <div class="card bg-success-lt border-0 mb-0">
                                        <div class="card-body py-3">
                                            <div class="subheader text-success">{{ __('Salary Advances') }}</div>
                                            <div class="h3 mb-0">{{ $advanceStats['active_advances'] ?? 0 }}</div>
                                            <div class="text-muted small">
                                                {{ __('Outstanding:') }} 
                                                <strong>{{ number_format($advanceStats['total_outstanding'] ?? 0, 2) }}</strong>
                                            </div>
                                            @if(($advanceStats['pending_approvals'] ?? 0) > 0)
                                                <div class="mt-2">
                                                    <span class="badge bg-warning-lt text-warning">
                                                        {{ $advanceStats['pending_approvals'] }} {{ __('pending') }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Overtime Summary Card --}}
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-muted" 
                                     width="24" height="24" viewBox="0 0 24 24" stroke-width="2" 
                                     stroke="currentColor" fill="none" stroke-linecap="round" 
                                     stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 8v4l3 3" />
                                    <circle cx="12" cy="12" r="9" />
                                </svg>
                                {{ __('Overtime Summary') }} 
                                <small class="text-muted fw-normal">(This Month)</small>
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-sm-4">
                                    <div class="h3 mb-0">{{ number_format($overtimeStats['total_hours'] ?? 0, 1) }}</div>
                                    <div class="text-muted small">{{ __('Total Hours') }}</div>
                                </div>
                                <div class="col-sm-4 border-start border-end">
                                    <div class="h3 mb-0">{{ number_format($overtimeStats['auto_calculated'] ?? 0, 1) }}</div>
                                    <div class="text-muted small">{{ __('Auto Calculated') }}</div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="h3 mb-0">{{ number_format($overtimeStats['manual_requests'] ?? 0, 1) }}</div>
                                    <div class="text-muted small">{{ __('Manual Requests') }}</div>
                                </div>
                            </div>
                            @if(($overtimeStats['pending_approvals'] ?? 0) > 0)
                                <div class="mt-3 text-center">
                                    <span class="badge bg-warning-lt text-warning">
                                        {{ $overtimeStats['pending_approvals'] }} {{ __('pending approvals') }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Charts Row --}}
            <div class="row row-deck row-cards mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Monthly Attendance') }} ({{ now()->format('Y') }})</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="attendanceChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Monthly Payroll') }} ({{ now()->format('Y') }})</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="payrollChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Lists Row: Pending Leaves & Recent Activities --}}
            <div class="row row-deck row-cards">
                
                {{-- Pending Leave Requests --}}
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-muted" 
                                     width="24" height="24" viewBox="0 0 24 24" stroke-width="2" 
                                     stroke="currentColor" fill="none" stroke-linecap="round" 
                                     stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-10z" />
                                    <path d="M8 3v4" />
                                    <path d="M16 3v4" />
                                    <path d="M4 11h16" />
                                    <path d="M8 15h2" />
                                    <path d="M12 15h4" />
                                </svg>
                                {{ __('Pending Leave Requests') }}
                            </h3>
                            <div class="card-actions">
                                <a href="{{ route('leave-applications.index', ['status' => 'pending']) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    {{ __('View All') }}
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            @if($pendingLeaves->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($pendingLeaves as $leave)
                                        <a href="{{ route('leave-applications.show', $leave) }}" 
                                           class="list-group-item list-group-item-action">
                                            <div class="row align-items-center">
                                                <div class="col-auto">
                                                    <div class="avatar bg-warning-lt text-warning">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" 
                                                             width="20" height="20" viewBox="0 0 24 24" 
                                                             stroke-width="2" stroke="currentColor" fill="none">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-10z" />
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="fw-bold">{{ $leave->employee->full_name }}</div>
                                                    <div class="text-muted small">
                                                        {{ $leave->leaveType->name }} • 
                                                        {{ $leave->days_applied }} {{ __('days') }} • 
                                                        {{ $leave->start_date->format('d M') }} - 
                                                        {{ $leave->end_date->format('d M Y') }}
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <span class="badge bg-warning-lt text-warning">
                                                        {{ __('Pending') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <div class="empty py-4">
                                    <div class="empty-icon text-muted">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                        </svg>
                                    </div>
                                    <p class="empty-title text-muted">{{ __('All caught up!') }}</p>
                                    <p class="empty-subtitle text-muted">
                                        {{ __('No pending leave requests at the moment.') }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Recent Activities --}}
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-muted" 
                                     width="24" height="24" viewBox="0 0 24 24" stroke-width="2" 
                                     stroke="currentColor" fill="none" stroke-linecap="round" 
                                     stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                    <path d="M12 8v4l3 3" />
                                </svg>
                                {{ __('Recent Activities') }}
                            </h3>
                        </div>
                        <div class="card-body p-0">
                            @if($recentActivities->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($recentActivities as $activity)
                                        <div class="list-group-item">
                                            <div class="row align-items-center">
                                                <div class="col-auto">
                                                    <div class="avatar bg-{{ $activity['color'] }}-lt text-{{ $activity['color'] }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" 
                                                             width="18" height="18" viewBox="0 0 24 24" 
                                                             stroke-width="2" stroke="currentColor" fill="none">
                                                            @if($activity['type'] === 'attendance')
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <circle cx="12" cy="12" r="9" />
                                                                <path d="M12 8v4l3 3" />
                                                            @elseif($activity['type'] === 'leave')
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-10z" />
                                                            @else
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                                                            @endif
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="text-muted small">
                                                        {{ $activity['created_at']->diffForHumans() }}
                                                    </div>
                                                    <div>{{ $activity['description'] }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="empty py-4">
                                    <div class="empty-icon text-muted">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12 6 12 12 16 14"></polyline>
                                        </svg>
                                    </div>
                                    <p class="empty-title text-muted">{{ __('No recent activities') }}</p>
                                    <p class="empty-subtitle text-muted">
                                        {{ __('Activities will appear here as they happen.') }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('page-scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Helper function to safely initialize charts
            function initChart(canvasId, config) {
                const canvas = document.getElementById(canvasId);
                if (!canvas) return;
                
                const ctx = canvas.getContext('2d');
                return new Chart(ctx, config);
            }

            // Attendance Chart
            initChart('attendanceChart', {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: '{{ __('Present Days') }}',
                        data: @json($attendanceChart ?? []),
                        borderColor: '#4ba600',
                        backgroundColor: 'rgba(75, 166, 0, 0.1)',
                        tension: 0.3,
                        fill: true,
                        pointRadius: 3,
                        pointHoverRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#1e293b',
                            bodyColor: '#64748b',
                            borderColor: '#e2e8f0',
                            borderWidth: 1,
                            padding: 12,
                            displayColors: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: { stepSize: 5 }
                        },
                        x: {
                            grid: { display: false }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });

            // Payroll Chart
            initChart('payrollChart', {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: '{{ __('Total Net Pay') }}',
                        data: @json($payrollChart ?? []),
                        backgroundColor: '#4ba600',
                        borderRadius: 6,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#1e293b',
                            bodyColor: '#64748b',
                            borderColor: '#e2e8f0',
                            borderWidth: 1,
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    return new Intl.NumberFormat('en-TZ', {
                                        style: 'currency',
                                        currency: 'TZS',
                                        minimumFractionDigits: 0,
                                        maximumFractionDigits: 0
                                    }).format(context.raw);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: {
                                callback: function(value) {
                                    return new Intl.NumberFormat('en-TZ', {
                                        style: 'currency',
                                        currency: 'TZS',
                                        notation: 'compact',
                                        maximumFractionDigits: 1
                                    }).format(value);
                                }
                            }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        });
    </script>
@endpush
