{{-- resources/views/attendance/list.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Attendance Records')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Attendance Records') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('View and manage all attendance records') }}
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('attendance.create', ['date' => $date->format('Y-m-d')]) }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        {{ __('Mark Attendance') }}
                    </a>
                    <a href="{{ route('attendance.upload') }}" class="btn btn-outline-info">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                            <polyline points="7 11 12 16 17 11" />
                            <line x1="12" y1="4" x2="12" y2="16" />
                        </svg>
                        {{ __('Upload Excel') }}
                    </a>
                    <div class="col-auto">
                        <div class="btn-group">
                            <a href="{{ route('attendance.index', ['view' => 'list']) }}" class="btn btn-outline-secondary">List View</a>
                            <a href="{{ route('attendance.index', ['view' => 'calendar']) }}" class="btn btn-primary active">Calendar View</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        {{-- Statistics Cards --}}
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Present</div>
                        </div>
                        <div class="h1 mb-2 text-success">{{ $stats['present'] }}</div>
                        <div class="d-flex mb-2">
                            <div>Present & Late combined</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Absent</div>
                        </div>
                        <div class="h1 mb-2 text-danger">{{ $stats['absent'] }}</div>
                        <div class="d-flex mb-2">
                            <div>No attendance recorded</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Late</div>
                        </div>
                        <div class="h1 mb-2 text-warning">{{ $stats['late'] }}</div>
                        <div class="d-flex mb-2">
                            <div>Arrived after start time</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Half Day</div>
                        </div>
                        <div class="h1 mb-2 text-info">{{ $stats['half_day'] }}</div>
                        <div class="d-flex mb-2">
                            <div>Worked half day</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filters Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Filters</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('attendance.index') }}" class="row g-3">
                    <input type="hidden" name="view" value="list">

                    <div class="col-md-3">
                        <label class="form-label">Employee</label>
                        <select class="form-select" name="employee_id">
                            <option value="">All Employees</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->full_name }} ({{ $employee->employee_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Date From</label>
                        <input type="date" class="form-control" name="date_from" value="{{ request('date_from', now()->startOfMonth()->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Date To</label>
                        <input type="date" class="form-control" name="date_to" value="{{ request('date_to', now()->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                            <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                            <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
                            <option value="half_day" {{ request('status') == 'half_day' ? 'selected' : '' }}>Half Day</option>
                            <option value="holiday" {{ request('status') == 'holiday' ? 'selected' : '' }}>Holiday</option>
                            <option value="leave" {{ request('status') == 'leave' ? 'selected' : '' }}>On Leave</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                    <path d="M21 21l-6 -6" />
                                </svg>
                                Apply Filters
                            </button>
                            <a href="{{ route('attendance.index', ['view' => 'list']) }}" class="btn btn-outline-secondary">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Attendance Table --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Attendance Records</h3>
                <div class="card-actions">
                    <div class="text-secondary">
                        Show
                        <div class="mx-2 d-inline-block">
                            <select id="perPage" class="form-select form-select-sm" style="width: 70px;">
                                <option value="15" {{ request('perPage', 15) == 15 ? 'selected' : '' }}>15</option>
                                <option value="25" {{ request('perPage', 15) == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('perPage', 15) == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('perPage', 15) == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                        entries
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-vcenter table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center" style="width: 5%">#</th>
                                <th>Date</th>
                                <th>Employee</th>
                                <th>Status</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Shift</th>
                                <th>Total Hours</th>
                                <th>Overtime</th>
                                <th>Source</th>
                                <th class="text-center" style="width: 10%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $attendance)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-bold">{{ $attendance->date->format('d/m/Y') }}</div>
                                    <div class="text-muted small">{{ $attendance->date->format('l') }}</div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-2 bg-primary-lt">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <circle cx="12" cy="7" r="4" />
                                                <path d="M5.5 21v-2a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v2" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $attendance->employee->full_name }}</div>
                                            <div class="text-muted small">{{ $attendance->employee->employee_code }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($attendance->status == 'present')
                                        <span class="badge bg-success">Present</span>
                                    @elseif($attendance->status == 'absent')
                                        <span class="badge bg-danger">Absent</span>
                                    @elseif($attendance->status == 'late')
                                        <span class="badge bg-warning">Late</span>
                                    @elseif($attendance->status == 'half_day')
                                        <span class="badge bg-info">Half Day</span>
                                    @elseif($attendance->status == 'holiday')
                                        <span class="badge bg-secondary">Holiday</span>
                                    @elseif($attendance->status == 'leave')
                                        <span class="badge bg-primary">On Leave</span>
                                    @endif
                                </td>
                                <td>{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '-' }}</td>
                                <td>{{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '-' }}</td>
                                <td>
                                    @if($attendance->shift_name)
                                        <div class="fw-bold">{{ $attendance->shift_name }}</div>
                                        <div class="text-muted small">
                                            {{ $attendance->scheduled_start ? \Carbon\Carbon::parse($attendance->scheduled_start)->format('H:i') : '--:--' }}
                                            -
                                            {{ $attendance->scheduled_end ? \Carbon\Carbon::parse($attendance->scheduled_end)->format('H:i') : '--:--' }}
                                        </div>
                                        @if($attendance->late_minutes > 0)
                                            <span class="badge bg-warning-lt">{{ $attendance->late_minutes }} min late</span>
                                        @elseif($attendance->grace_period_applied)
                                            <span class="badge bg-green-lt">Grace applied</span>
                                        @endif
                                    @else
                                        <span class="text-muted">Default hours</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if($attendance->total_hours)
                                        <span class="fw-bold">{{ number_format($attendance->total_hours, 2) }} hrs</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if($attendance->overtime_hours)
                                        <span class="text-warning">{{ number_format($attendance->overtime_hours, 2) }} hrs</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($attendance->source == 'manual')
                                        <span class="badge bg-info">Manual</span>
                                    @elseif($attendance->source == 'biometric')
                                        <span class="badge bg-success">Biometric</span>
                                    @elseif($attendance->source == 'import')
                                        <span class="badge bg-warning">Import</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($attendance->source) }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('attendance.edit', $attendance->uuid) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M9 7h-3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3" />
                                                <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                                            </svg>
                                        </a>
                                        <button class="btn btn-sm btn-danger" onclick="deleteAttendance('{{ $attendance->uuid }}')" title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="4" y1="7" x2="20" y2="7" />
                                                <line x1="10" y1="11" x2="10" y2="17" />
                                                <line x1="14" y1="11" x2="14" y2="17" />
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="11" class="text-center py-4">
                                    <div class="empty">
                                        <div class="empty-header">No attendance records found</div>
                                        <p class="empty-title">Try adjusting your search or filter</p>
                                        <div class="empty-action">
                                            <a href="{{ route('attendance.create') }}" class="btn btn-primary">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <line x1="12" y1="5" x2="12" y2="19" />
                                                    <line x1="5" y1="12" x2="19" y2="12" />
                                                </svg>
                                                Mark Attendance
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 d-flex align-items-center">
                    <p class="m-0 text-secondary d-none d-sm-block">
                        Showing <span>{{ $attendances->firstItem() }}</span> to <span>{{ $attendances->lastItem() }}</span> of <span>{{ $attendances->total() }}</span> entries
                    </p>
                    <ul class="pagination m-0 ms-auto">
                        {{ $attendances->links() }}
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal modal-blur fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 9v4" />
                    <path d="M12 17h.01" />
                    <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9-9 9-9-1.8-9-9 1.8-9 9-9z" />
                </svg>
                <h3>Delete Attendance Record</h3>
                <div class="text-secondary">
                    Are you sure you want to delete this attendance record?
                    <br>
                    This action cannot be undone.
                </div>
                <form id="deleteForm" method="POST" class="mt-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        Confirm Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('page-scripts')
<script>
    // Handle per page change
    document.getElementById('perPage')?.addEventListener('change', function() {
        const url = new URL(window.location.href);
        url.searchParams.set('perPage', this.value);
        window.location.href = url.toString();
    });

    // Delete attendance
    let deleteUuid = null;

    function deleteAttendance(uuid) {
        deleteUuid = uuid;
        const form = document.getElementById('deleteForm');
        form.action = `/attendance/${uuid}`;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }

    // Auto-submit delete form
    document.getElementById('deleteForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Deleting...';

        fetch(this.action, {
            method: 'POST',
            body: new FormData(this),
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert(data.message || 'Error deleting record');
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Confirm Delete';
            }
        })
        .catch(error => {
            alert('Error deleting record');
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Confirm Delete';
        });
    });

    // Quick status filter (from cards)
    document.querySelectorAll('.card .h1').forEach((card, index) => {
        card.addEventListener('click', function() {
            const status = ['present', 'absent', 'late', 'half_day'][index];
            const url = new URL(window.location.href);
            url.searchParams.set('status', status);
            window.location.href = url.toString();
        });
    });
</script>
@endpush
