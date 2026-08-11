{{-- resources/views/reports/employee.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Employee Report')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Employee Report') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Complete employee directory with all details') }}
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
                <form method="GET" action="{{ route('reports.employee') }}" id="filterForm">
                    <div class="row g-3">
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
                            <label class="form-label">Position</label>
                            <select name="position_id" class="form-select">
                                <option value="">All Positions</option>
                                @foreach($positions as $position)
                                    <option value="{{ $position->id }}" {{ request('position_id') == $position->id ? 'selected' : '' }}>
                                        {{ $position->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Employment Status</label>
                            <select name="employment_status" class="form-select">
                                <option value="">All Status</option>
                                <option value="active" {{ request('employment_status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="terminated" {{ request('employment_status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
                                <option value="on_leave" {{ request('employment_status') == 'on_leave' ? 'selected' : '' }}>On Leave</option>
                                <option value="suspended" {{ request('employment_status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <label class="form-label">Search</label>
                                    <input type="text" name="search" class="form-control" placeholder="Name, code, ID..." value="{{ request('search') }}">
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="ti ti-filter"></i> Apply Filters
                                    </button>
                                    <a href="{{ route('reports.employee') }}" class="btn btn-secondary me-2">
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
                <div class="card bg-primary-lt">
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
                <h3 class="card-title">Employee List</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-vcenter table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Employee Code</th>
                                <th>Full Name</th>
                                <th>Branch</th>
                                <th>Department</th>
                                <th>Position</th>
                                <th>Status</th>
                                <th>Hire Date</th>
                                <th>Email</th>
                                <th>Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $employee)
                                <tr class="table-light">
                                    <td><strong>{{ $employee['Employee Code'] }}</strong></td>
                                    <td>{{ $employee['Full Name'] }}</td>
                                    <td>{{ $employee['Branch'] }}</td>
                                    <td>{{ $employee['Department'] }}</td>
                                    <td>{{ $employee['Position'] }}</td>
                                    <td>
                                    @if($employee['Employment Status'] == 'Active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($employee['Employment Status'] == 'Terminated')
                                        <span class="badge bg-danger">Terminated</span>
                                    @else
                                        <span class="badge bg-warning">{{ $employee['Employment Status'] }}</span>
                                    @endif
                                    </td>
                                    <td>{{ $employee['Hire Date'] }}</td>
                                    <td>{{ $employee['Email'] }}</td>
                                    <td>{{ $employee['Phone'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">No employees found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if(count($data) > 0)
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-6">
                        <div class="text-muted">
                            Showing {{ count($data) }} records
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
