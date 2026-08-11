{{-- resources/views/reports/attendance.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Attendance Report')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Attendance Report') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Employee attendance summary by period') }}
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        {{-- Filters --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Filters</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('reports.attendance') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Date From</label>
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from', now()->startOfMonth()->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date To</label>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to', now()->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-select">
                                <option value="">All Departments</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Employee</label>
                            <select name="employee_id" class="form-select">
                                <option value="">All Employees</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between">
                                <div></div>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="ti ti-filter"></i> Apply Filters
                                    </button>
                                    <a href="{{ route('reports.attendance') }}" class="btn btn-secondary me-2">
                                        <i class="ti ti-refresh"></i> Reset
                                    </a>
                                    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="ti ti-download"></i> Export
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['export' => 'excel']) }}">
                                            <i class="ti ti-file-spreadsheet"></i> Excel
                                        </a>
                                        <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}">
                                            <i class="ti ti-file-text"></i> CSV
                                        </a>
                                        <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['export' => 'pdf']) }}">
                                            <i class="ti ti-file-pdf"></i> PDF
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-success-lt">
                    <div class="card-body">
                        <div class="text-muted">Total Records</div>
                        <div class="h2 mb-0">{{ $summary['total_records'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Results Table --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Attendance Summary</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-vcenter table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Employee Code</th>
                                <th>Employee Name</th>
                                <th>Department</th>
                                <th>Present</th>
                                <th>Absent</th>
                                <th>Late</th>
                                <th>Half Day</th>
                                <th>Leave</th>
                                <th>Total Hours</th>
                                <th>Overtime Hours</th>
                                <th>Attendance Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $record)
                                <tr class="table-light">
                                    <td><strong>{{ $record['Employee Code'] }}</strong></td>
                                    <td>{{ $record['Employee Name'] }}</td>
                                    <td>{{ $record['Department'] }}</td>
                                    <td class="text-center text-success">{{ $record['Present Days'] }}</td>
                                    <td class="text-center text-danger">{{ $record['Absent Days'] }}</td>
                                    <td class="text-center text-warning">{{ $record['Late Days'] }}</td>
                                    <td class="text-center text-info">{{ $record['Half Days'] }}</td>
                                    <td class="text-center text-primary">{{ $record['Leave Days'] }}</td>
                                    <td class="text-center">{{ number_format($record['Total Hours'], 1) }}</td>
                                    <td class="text-center">{{ number_format($record['Overtime Hours'], 1) }}</td>
                                    <td class="text-center">
                                    @php
                                        $rate = $record['Attendance Rate'];
                                        $badgeClass = $rate >= 90 ? 'success' : ($rate >= 75 ? 'warning' : 'danger');
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">{{ $rate }}%</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-4">No attendance records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
