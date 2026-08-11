{{-- resources/views/attendance/create.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Mark Attendance')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Mark Attendance') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ date('l, d F Y', strtotime($date)) }}
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <form action="{{ route('attendance.store') }}" method="POST">
            @csrf
            <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Employee Attendance</h3>
                    <div class="card-actions">
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-outline-success" onclick="bulkStatus('present')">All Present</button>
                            <button type="button" class="btn btn-sm btn-outline-warning" onclick="bulkStatus('late')">All Late</button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="bulkStatus('absent')">All Absent</button>
                            <button type="button" class="btn btn-sm btn-outline-info" onclick="bulkStatus('half_day')">All Half Day</button>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="bulkStatus('leave')">All Leave</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-vcenter">
                            <thead class="thead-light">
                                <tr></tr>
                                    <th class="text-center" style="width: 5%">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>Employee</th>
                                    <th style="width: 15%">Status</th>
                                    <th style="width: 15%">Check In</th>
                                    <th style="width: 15%">Check Out</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($employees as $employee)
                                    @php
                                        $existing = $existingAttendances[$employee->id] ?? null;
                                    @endphp
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" class="employee-checkbox" value="{{ $employee->id }}">
                                        </td>
                                        <td>
                                            <div class="fw-bold">{{ $employee->full_name }}</div>
                                            <div class="text-muted small">{{ $employee->employee_code }}</div>
                                        </td>
                                        <td>
                                            <select name="attendances[{{ $loop->index }}][employee_id]" class="d-none" value="{{ $employee->id }}">
                                                <input type="hidden" name="attendances[{{ $loop->index }}][employee_id]" value="{{ $employee->id }}">
                                            </select>
                                            <select name="attendances[{{ $loop->index }}][status]" class="form-select status-select">
                                                <option value="present" {{ ($existing->status ?? '') == 'present' ? 'selected' : '' }}>Present</option>
                                                <option value="late" {{ ($existing->status ?? '') == 'late' ? 'selected' : '' }}>Late</option>
                                                <option value="absent" {{ ($existing->status ?? '') == 'absent' ? 'selected' : '' }}>Absent</option>
                                                <option value="half_day" {{ ($existing->status ?? '') == 'half_day' ? 'selected' : '' }}>Half Day</option>
                                                <option value="holiday" {{ ($existing->status ?? '') == 'holiday' ? 'selected' : '' }}>Holiday</option>
                                                <option value="leave" {{ ($existing->status ?? '') == 'leave' ? 'selected' : '' }}>On Leave</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="time" name="attendances[{{ $loop->index }}][check_in]" class="form-control" value="{{ $existing->check_in ?? '' }}">
                                        </td>
                                        <td>
                                            <input type="time" name="attendances[{{ $loop->index }}][check_out]" class="form-control" value="{{ $existing->check_out ?? '' }}">
                                        </td>
                                        <td>
                                            <input type="text" name="attendances[{{ $loop->index }}][notes]" class="form-control" value="{{ $existing->notes ?? '' }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('attendance.index') }}" class="btn btn-outline-warning me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Attendance</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('page-scripts')
<script>
    // Select All functionality
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.employee-checkbox');

    selectAll.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = this.checked);
    });

    // Bulk status update
    function bulkStatus(status) {
        checkboxes.forEach(cb => {
            if (cb.checked) {
                const row = cb.closest('tr');
                const statusSelect = row.querySelector('.status-select');
                if (statusSelect) {
                    statusSelect.value = status;
                }
            }
        });
    }

    // Auto-calculate hours when check-in/out are filled
    document.querySelectorAll('input[type="time"]').forEach(input => {
        input.addEventListener('change', function() {
            const row = this.closest('tr');
            const checkIn = row.querySelector('input[name*="check_in"]').value;
            const checkOut = row.querySelector('input[name*="check_out"]').value;

            if (checkIn && checkOut) {
                // Optional: calculate and show total hours
                console.log('Check-in:', checkIn, 'Check-out:', checkOut);
            }
        });
    });
</script>
@endpush
