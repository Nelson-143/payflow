{{-- resources/views/portal/attendance.blade.php --}}
@extends('layouts.portal')
@section('title', 'My Attendance')

@push('page-styles')
<style>
    .stat-icon-wrap {
        width: 44px; height: 44px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .stat-icon-wrap.amber { background: rgba(239,159,39,0.12); }
    .stat-icon-wrap.green { background: rgba(99,153,34,0.12); }
    .stat-icon-wrap.red   { background: rgba(226,75,74,0.12); }
    .stat-icon-wrap.blue  { background: rgba(55,138,221,0.12); }

    .badge-present  { background: rgba(99,153,34,0.12);  color: #3B6D11; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
    .badge-absent   { background: rgba(226,75,74,0.12);  color: #A32D2D; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
    .badge-late     { background: rgba(239,159,39,0.15); color: #854F0B; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
    .badge-leave    { background: rgba(55,138,221,0.12); color: #185FA5; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
    .badge-halfday  { background: rgba(136,135,128,0.12);color: #5F5E5A; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }

    .btn-orange         { background: #EF9F27; color: #fff; border: none; }
    .btn-orange:hover   { background: #4ba600; color: #fff; }
    .btn-outline-orange { color: #4ba600; border-color: #EF9F27; background: transparent; }
    .btn-outline-orange:hover { background: rgba(239,159,39,0.1); color: #4ba600; border-color: #4ba600; }

    .card { border: 0.5px solid var(--tblr-border-color, #e6e7e9); }
    .card-header { border-bottom: 0.5px solid var(--tblr-border-color, #e6e7e9); }

    .table thead th {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--tblr-muted, #6b7280);
    }
    .table tbody tr:hover { background: rgba(239,159,39,0.03); }

    .attendance-progress {
        height: 5px;
        border-radius: 99px;
        background: rgba(239,159,39,0.12);
        overflow: hidden;
    }
    .attendance-progress-bar {
        height: 100%;
        border-radius: 99px;
        background: #EF9F27;
        transition: width 0.6s ease;
    }
</style>
@endpush

@section('content')

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle text-muted">Employee Portal</div>
                <h2 class="page-title">My Attendance</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <span class="text-muted small">
                    {{ $dateFrom->format('d M Y') }} — {{ $dateTo->format('d M Y') }}
                </span>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        @php $summary['total'] = $summary['total'] ?? 0; @endphp

        {{-- ============================================================ --}}
        {{-- SUMMARY STAT CARDS --}}
        {{-- ============================================================ --}}
        <div class="row row-cards mb-4">

            {{-- Present --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap green me-3">
                                <lord-icon src="https://cdn.lordicon.com/azemaxsk.json" trigger="hover" colors="primary:#3B6D11" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Present Days</div>
                        </div>
                        <div class="h1 mb-1" style="color:#639922;">{{ $summary['present'] }}</div>
                        @php $presentRate = $summary['total'] > 0 ? round(($summary['present'] / $summary['total']) * 100) : 0; @endphp
                        <div class="text-muted small mb-2">{{ $presentRate }}% attendance rate</div>
                        <div class="attendance-progress">
                            <div class="attendance-progress-bar" style="width:{{ $presentRate }}%;background:#639922;"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Absent --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap red me-3">
                                <lord-icon src="https://cdn.lordicon.com/qlpudrww.json" trigger="hover" colors="primary:#A32D2D" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Absent Days</div>
                        </div>
                        <div class="h1 mb-1" style="color:#E24B4A;">{{ $summary['absent'] }}</div>
                        @php $absentRate = $summary['total'] > 0 ? round(($summary['absent'] / $summary['total']) * 100) : 0; @endphp
                        <div class="text-muted small mb-2">{{ $absentRate }}% of period</div>
                        <div class="attendance-progress">
                            <div class="attendance-progress-bar" style="width:{{ $absentRate }}%;background:#E24B4A;"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Late --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap amber me-3">
                                <lord-icon src="https://cdn.lordicon.com/kiqyrejq.json" trigger="hover" colors="primary:#4ba600" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Late Arrivals</div>
                        </div>
                        <div class="h1 mb-1" style="color:#EF9F27;">{{ $summary['late'] }}</div>
                        @php $lateRate = $summary['total'] > 0 ? round(($summary['late'] / $summary['total']) * 100) : 0; @endphp
                        <div class="text-muted small mb-2">{{ $lateRate }}% of period</div>
                        <div class="attendance-progress">
                            <div class="attendance-progress-bar" style="width:{{ $lateRate }}%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- On Leave --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap blue me-3">
                                <lord-icon src="https://cdn.lordicon.com/kydcudfv.json" trigger="hover" colors="primary:#185FA5" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">On Leave</div>
                        </div>
                        <div class="h1 mb-1" style="color:#378ADD;">{{ $summary['leave'] }}</div>
                        @php $leaveRate = $summary['total'] > 0 ? round(($summary['leave'] / $summary['total']) * 100) : 0; @endphp
                        <div class="text-muted small mb-2">{{ $leaveRate }}% of period</div>
                        <div class="attendance-progress">
                            <div class="attendance-progress-bar" style="width:{{ $leaveRate }}%;background:#378ADD;"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ============================================================ --}}
        {{-- FILTER + TABLE --}}
        {{-- ============================================================ --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <lord-icon src="https://cdn.lordicon.com/azemaxsk.json" trigger="hover" colors="primary:#4ba600" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                    Attendance Records
                </h3>
                <div class="card-actions">
                    {{-- Inline filter --}}
                    <form method="GET" class="d-flex align-items-center gap-2">
                        <input type="date"
                               name="date_from"
                               class="form-control form-control-sm"
                               value="{{ $dateFrom->format('Y-m-d') }}"
                               style="width:140px;">
                        <span class="text-muted small">to</span>
                        <input type="date"
                               name="date_to"
                               class="form-control form-control-sm"
                               value="{{ $dateTo->format('Y-m-d') }}"
                               style="width:140px;">
                        <button type="submit" class="btn btn-sm btn-orange">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 6h16"/><path d="M7 12h10"/><path d="M10 18h4"/>
                            </svg>
                            Filter
                        </button>
                        <a href="{{ route('portal.attendance') }}" class="btn btn-sm btn-outline-orange">Reset</a>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Day</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Total Hours</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                            <tr>
                                <td class="fw-medium">{{ $attendance->date->format('d M Y') }}</td>
                                <td class="text-muted">{{ $attendance->date->format('l') }}</td>
                                <td>
                                    @if($attendance->check_in)
                                        <span class="fw-medium">{{ \Carbon\Carbon::parse($attendance->check_in)->format('H:i') }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($attendance->check_out)
                                        <span class="fw-medium">{{ \Carbon\Carbon::parse($attendance->check_out)->format('H:i') }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($attendance->total_hours > 0)
                                        <span class="fw-medium">{{ number_format($attendance->total_hours, 1) }}</span>
                                        <span class="text-muted small">hrs</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($attendance->status == 'present')
                                        <span class="badge-present">Present</span>
                                    @elseif($attendance->status == 'absent')
                                        <span class="badge-absent">Absent</span>
                                    @elseif($attendance->status == 'late')
                                        <span class="badge-late">Late</span>
                                    @elseif($attendance->status == 'leave')
                                        <span class="badge-leave">On Leave</span>
                                    @elseif($attendance->status == 'half_day')
                                        <span class="badge-halfday">Half Day</span>
                                    @else
                                        <span class="badge-halfday">{{ ucfirst($attendance->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="text-center py-5">
                                        <lord-icon src="https://cdn.lordicon.com/azemaxsk.json" trigger="hover" colors="primary:#d1d5db" style="width:48px;height:48px;"></lord-icon>
                                        <p class="text-muted mt-3 mb-0">No attendance records found for this period</p>
                                        <a href="{{ route('portal.attendance') }}" class="btn btn-sm btn-outline-orange mt-3">Clear Filter</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($attendances->hasPages())
                <div class="card-footer d-flex align-items-center">
                    <p class="m-0 text-muted small">
                        Showing <strong>{{ $attendances->firstItem() }}</strong> to <strong>{{ $attendances->lastItem() }}</strong>
                        of <strong>{{ $attendances->total() }}</strong> records
                    </p>
                    <div class="ms-auto">
                        {{ $attendances->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </div>

    </div>{{-- /.container-xl --}}
</div>{{-- /.page-body --}}

@endsection
