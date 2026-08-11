{{-- resources/views/portal/dashboard.blade.php --}}
@extends('layouts.portal')
@section('title', 'Dashboard')

@push('page-styles')
<style>
    .welcome-hero {
        background: #0D1B2A; /* deep midnight blue */
    border-radius: var(--tblr-border-radius-lg, 8px);
    position: relative;
    overflow: hidden;
    }
    .welcome-hero::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 200px; height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,0.07);
        pointer-events: none;
    }
    .welcome-hero::after {
        content: '';
        position: absolute;
        bottom: -60px; right: 60px;
        width: 160px; height: 160px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
        pointer-events: none;
    }
    .stat-icon-wrap {
        width: 44px; height: 44px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .stat-icon-wrap.amber  { background: rgba(239,159,39,0.12); }
    .stat-icon-wrap.green  { background: rgba(99,153,34,0.12); }
    .stat-icon-wrap.blue   { background: rgba(55,138,221,0.12); }
    .stat-icon-wrap.red    { background: rgba(226,75,74,0.12); }

    .payslip-month-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        background: #EF9F27;
        flex-shrink: 0;
        margin-top: 6px;
    }
    .attendance-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .btn-orange {
        background: #EF9F27;
        color: #fff;
        border: none;
    }
    .btn-orange:hover {
        background: #4ba600;
        color: #fff;
    }
    .btn-outline-orange {
        color: #4ba600;
        border-color: #EF9F27;
        background: transparent;
    }
    .btn-outline-orange:hover {
        background: rgba(239,159,39,0.1);
        color: #4ba600;
        border-color: #4ba600;
    }
    .badge-present  { background: rgba(99,153,34,0.12);  color: #3B6D11; }
    .badge-absent   { background: rgba(226,75,74,0.12);  color: #A32D2D; }
    .badge-late     { background: rgba(239,159,39,0.15); color: #854F0B; }
    .badge-leave    { background: rgba(55,138,221,0.12); color: #185FA5; }
    .badge-other    { background: rgba(136,135,128,0.12);color: #5F5E5A; }

    .leave-status-badge {
        font-size: 11px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
    }
    .card { border: 0.5px solid var(--tblr-border-color, #e6e7e9); }
    .card-header { border-bottom: 0.5px solid var(--tblr-border-color, #e6e7e9); }
    .list-group-item { border-color: var(--tblr-border-color, #e6e7e9); }
</style>
@endpush

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Dashboard</h2>
                <div class="text-muted mt-1">
                    <span>{{ now()->format('l, d F Y') }}</span>
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <button class="btn btn-orange" data-bs-toggle="modal" data-bs-target="#leaveRequestModal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                    </svg>
                    Request Leave
                </button>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        {{-- ============================================================ --}}
        {{-- WELCOME HERO --}}
        {{-- ============================================================ --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="welcome-hero p-4">
                    <div class="row align-items-center">
                        <div class="col">
                            <h2 class="mb-1 text-white fw-bold">Welcome back, {{ $employee->first_name }}! 👋</h2>
                            <p class="mb-0" style="color:rgba(255,255,255,0.75); font-size:14px;">
                                {{ $employee->position->title ?? 'Employee' }}
                                &nbsp;·&nbsp;
                                {{ $employee->department->name ?? ($employee->branch->name ?? 'Company') }}
                            </p>
                        </div>
                        <div class="col-auto d-none d-md-flex align-items-center gap-2">
                            @php
                                $avatarPath = Auth::user()->photo ? asset('storage/profile/' . Auth::user()->photo) : null;
                                $initials   = strtoupper(substr($employee->first_name,0,1) . substr($employee->last_name,0,1));
                            @endphp
                            @if($avatarPath)
                                <span class="avatar avatar-lg avatar-rounded" style="background-image:url('{{ $avatarPath }}');background-size:cover;background-position:center;border:3px solid rgba(255,255,255,0.4);"></span>
                            @else
                                <span class="avatar avatar-lg avatar-rounded" style="background:rgba(255,255,255,0.2);color:#fff;font-weight:600;font-size:18px;border:3px solid rgba(255,255,255,0.4);">{{ $initials }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- STAT CARDS --}}
        {{-- ============================================================ --}}
        <div class="row row-cards mb-4">

            {{-- Attendance Rate --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap amber me-3">
                                <lord-icon src="https://cdn.lordicon.com/azemaxsk.json" trigger="hover" colors="primary:#4ba600" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Attendance Rate</div>
                        </div>
                        <div class="d-flex align-items-baseline">
                            <div class="h1 mb-0 me-2" style="color:#EF9F27;">{{ $attendanceStats['attendance_rate'] }}%</div>
                        </div>
                        <div class="text-muted small mb-3">
                            {{ $attendanceStats['present'] }} / {{ $attendanceStats['total_days'] }} days present
                        </div>
                        <div class="progress" style="height:5px;background:rgba(239,159,39,0.15);">
                            <div class="progress-bar" style="width:{{ $attendanceStats['attendance_rate'] }}%;background:#EF9F27;"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pending Leaves --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap blue me-3">
                                <lord-icon src="https://cdn.lordicon.com/kydcudfv.json" trigger="hover" colors="primary:#185FA5" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Pending Leaves</div>
                        </div>
                        <div class="h1 mb-0" style="color:#378ADD;">{{ $leaveStats['pending'] }}</div>
                        <div class="text-muted small mb-3">
                            {{ $leaveStats['total_days_taken'] }} days taken this year
                        </div>
                        <a href="{{ route('portal.leave-requests') }}" class="small" style="color:#EF9F27;text-decoration:none;font-weight:500;">
                            View Details →
                        </a>
                    </div>
                </div>
            </div>

            {{-- Active Loans --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap red me-3">
                                <lord-icon src="https://cdn.lordicon.com/hnzvpwtz.json" trigger="hover" state="morph-card" colors="primary:#A32D2D" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Active Loans</div>
                        </div>
                        <div class="h1 mb-0" style="color:#E24B4A;">{{ $loanStats['active'] }}</div>
                        <div class="text-muted small mb-3">
                            Outstanding: <strong>{{ number_format($loanStats['total_outstanding'], 2) }}</strong>
                        </div>
                        <a href="{{ route('portal.loans') }}" class="small" style="color:#EF9F27;text-decoration:none;font-weight:500;">
                            View Details →
                        </a>
                    </div>
                </div>
            </div>

            {{-- Overtime --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap green me-3">
                                <lord-icon src="https://cdn.lordicon.com/kiqyrejq.json" trigger="hover" colors="primary:#3B6D11" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Overtime (This Month)</div>
                        </div>
                        <div class="h1 mb-0" style="color:#639922;">{{ number_format($overtimeStats['total_hours'], 1) }} <small class="fs-4 fw-normal text-muted">hrs</small></div>
                        <div class="text-muted small mb-3">
                            {{ $overtimeStats['pending'] }} pending approval
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ============================================================ --}}
        {{-- PAYSLIPS + UPCOMING LEAVE --}}
        {{-- ============================================================ --}}
        <div class="row row-cards mb-4">

            {{-- Recent Payslips --}}
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">
                            <lord-icon src="https://cdn.lordicon.com/xuoapdes.json" trigger="hover" colors="primary:#4ba600" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                            Recent Payslips
                        </h3>
                        <div class="card-actions">
                            <a href="{{ route('portal.payslips') }}" class="btn btn-sm btn-outline-orange">View All</a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        @if($recentPayrolls->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($recentPayrolls as $payroll)
                                    <div class="list-group-item px-4 py-3">
                                        <div class="row align-items-center g-2">
                                            <div class="col-auto">
                                                <div class="payslip-month-dot mt-0" style="width:10px;height:10px;margin-top:0;"></div>
                                            </div>
                                            <div class="col">
                                                <div class="fw-medium">{{ $payroll['month'] }}</div>
                                                <div class="text-muted small">Gross: TZS {{ number_format($payroll['gross'], 2) }}</div>
                                            </div>
                                            <div class="col-auto text-end">
                                                <div class="fw-bold" style="color:#EF9F27;">TZS {{ number_format($payroll['net'], 2) }}</div>
                                                <div class="text-muted small">Net Pay</div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <lord-icon src="https://cdn.lordicon.com/xuoapdes.json" trigger="hover" colors="primary:#d1d5db" style="width:48px;height:48px;"></lord-icon>
                                <p class="text-muted mt-3 mb-0">No payslips available yet</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Upcoming Leave --}}
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">
                            <lord-icon src="https://cdn.lordicon.com/kydcudfv.json" trigger="hover" colors="primary:#4ba600" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                            Upcoming Leave
                        </h3>
                        <div class="card-actions">
                            <button class="btn btn-sm btn-orange" data-bs-toggle="modal" data-bs-target="#leaveRequestModal">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                                </svg>
                                New Request
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        @if($upcomingLeaves->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($upcomingLeaves as $leave)
                                    <div class="list-group-item px-4 py-3">
                                        <div class="row align-items-center g-2">
                                            <div class="col-auto">
                                                <span class="avatar avatar-sm" style="background:rgba(239,159,39,0.12);color:#4ba600;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M11.5 17h-7.5a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v6"/><path d="M16 3v4"/><path d="M8 3v4"/><path d="M4 11h16"/><path d="M15 19l2 2l4 -4"/></svg>
                                                </span>
                                            </div>
                                            <div class="col">
                                                <div class="fw-medium">{{ $leave->leaveType->name }}</div>
                                                <div class="text-muted small">
                                                    {{ $leave->start_date->format('d M') }} – {{ $leave->end_date->format('d M Y') }}
                                                    &nbsp;·&nbsp; {{ $leave->days_applied }} days
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                @php $status = $leave->status ?? 'approved'; @endphp
                                                @if($status === 'approved')
                                                    <span class="leave-status-badge badge-present">Approved</span>
                                                @elseif($status === 'pending')
                                                    <span class="leave-status-badge badge-late">Pending</span>
                                                @else
                                                    <span class="leave-status-badge badge-absent">Rejected</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <lord-icon src="https://cdn.lordicon.com/kydcudfv.json" trigger="hover" colors="primary:#d1d5db" style="width:48px;height:48px;"></lord-icon>
                                <p class="text-muted mt-3 mb-0">No upcoming leave scheduled</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        {{-- ============================================================ --}}
        {{-- RECENT ATTENDANCE + BIRTHDAYS --}}
        {{-- ============================================================ --}}
        <div class="row row-cards">

            {{-- Recent Attendance --}}
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <lord-icon src="https://cdn.lordicon.com/azemaxsk.json" trigger="hover" colors="primary:#4ba600" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                            Recent Attendance
                        </h3>
                        <div class="card-actions">
                            <a href="{{ route('portal.attendance') }}" class="btn btn-sm btn-outline-orange">View All</a>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentAttendance as $attendance)
                                    <tr>
                                        <td class="text-muted">{{ $attendance->date->format('d M Y') }}</td>
                                        <td>{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '—' }}</td>
                                        <td>{{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '—' }}</td>
                                        <td>
                                            @if($attendance->status == 'present')
                                                <span class="badge leave-status-badge badge-present">Present</span>
                                            @elseif($attendance->status == 'absent')
                                                <span class="badge leave-status-badge badge-absent">Absent</span>
                                            @elseif($attendance->status == 'late')
                                                <span class="badge leave-status-badge badge-late">Late</span>
                                            @elseif($attendance->status == 'leave')
                                                <span class="badge leave-status-badge badge-leave">On Leave</span>
                                            @else
                                                <span class="badge leave-status-badge badge-other">{{ ucfirst($attendance->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">No attendance records found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Team Birthdays --}}
            <div class="col-md-5">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">
                            <lord-icon src="https://cdn.lordicon.com/jqisugjj.json" trigger="hover" colors="primary:#4ba600" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                            Team Birthdays
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        @if($upcomingBirthdays->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($upcomingBirthdays as $birthday)
                                    @php
                                        $bInitials = strtoupper(substr($birthday->first_name,0,1) . substr($birthday->last_name,0,1));
                                        $bDate = \Carbon\Carbon::parse($birthday->date_of_birth);
                                        $isToday = $bDate->isSameDay(now()) || $bDate->copy()->setYear(now()->year)->isToday();
                                    @endphp
                                    <div class="list-group-item px-4 py-3">
                                        <div class="row align-items-center g-2">
                                            <div class="col-auto">
                                                <span class="avatar avatar-sm" style="background:rgba(239,159,39,0.12);color:#4ba600;font-weight:600;font-size:12px;">
                                                    {{ $bInitials }}
                                                </span>
                                            </div>
                                            <div class="col">
                                                <div class="fw-medium">{{ $birthday->first_name }} {{ $birthday->last_name }}</div>
                                                <div class="text-muted small">{{ $bDate->format('d F') }}</div>
                                            </div>
                                            @if($isToday)
                                                <div class="col-auto">
                                                    <span class="badge leave-status-badge badge-late">🎂 Today!</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <lord-icon src="https://cdn.lordicon.com/jqisugjj.json" trigger="hover" colors="primary:#d1d5db" style="width:48px;height:48px;"></lord-icon>
                                <p class="text-muted mt-3 mb-0">No upcoming birthdays</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

    </div>{{-- /.container-xl --}}
</div>{{-- /.page-body --}}

{{-- ============================================================ --}}
{{-- LEAVE REQUEST MODAL --}}
{{-- ============================================================ --}}
<div class="modal modal-blur fade" id="leaveRequestModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom:0.5px solid var(--tblr-border-color);">
                <h5 class="modal-title">
                    <lord-icon src="https://cdn.lordicon.com/kydcudfv.json" trigger="hover" colors="primary:#4ba600" style="width:20px;height:20px;margin-right:8px;"></lord-icon>
                    Request Leave
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('portal.leave-request.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Leave Type</label>
                        <select class="form-select" name="leave_type_id" required>
                            <option value="">Select Leave Type</option>
                            @if(isset($leaveBalances))
                                @foreach($leaveBalances as $balance)
                                    <option value="{{ $balance->leave_type_id }}">
                                        {{ $balance->leaveType->name }} ({{ $balance->remaining_days }} days available)
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label required">Start Date</label>
                                <input type="date" class="form-control" name="start_date" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label required">End Date</label>
                                <input type="date" class="form-control" name="end_date" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Reason</label>
                        <textarea class="form-control" name="reason" rows="3" required placeholder="Please provide reason for leave…"></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:0.5px solid var(--tblr-border-color);">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-orange ms-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M5 12l5 5l10 -10"/>
                        </svg>
                        Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
