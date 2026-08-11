{{-- resources/views/reports/leave.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Leave Analysis Report')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Leave Analysis Report') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Employee leave trends and balances') }}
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
                <form method="GET" action="{{ route('reports.leave') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Year</label>
                            <select name="year" class="form-select">
                                @for($y = date('Y')-2; $y <= date('Y')+1; $y++)
                                    <option value="{{ $y }}" {{ request('year', date('Y')) == $y ? 'selected' : '' }}>
                                        {{ $y }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-4">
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
                        <div class="col-md-4">
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="ti ti-filter"></i> Apply
                                </button>
                                <a href="{{ route('reports.leave') }}" class="btn btn-secondary me-2">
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
                </form>
            </div>
        </div>

        {{-- Results Table --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Leave Summary</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-vcenter table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Employee Code</th>
                                <th>Employee Name</th>
                                <th>Department</th>
                                <th>Total Leave Days</th>
                                <th>Number of Leaves</th>
                                <th>Leave Breakdown</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $record)
                                <tr class="table-light">
                                    <td><strong>{{ $record['Employee Code'] }}</strong></td>
                                    <td>{{ $record['Employee Name'] }}</td>
                                    <td>{{ $record['Department'] }}</td>
                                    <td class="text-center">{{ $record['Total Leave Days'] }}</td>
                                    <td class="text-center">{{ $record['Number of Leaves'] }}</td>
                                    <td>
                                    @php
                                        $breakdown = json_decode($record['Leave Breakdown'], true);
                                    @endphp
                                    @if(is_array($breakdown))
                                        @foreach($breakdown as $item)
                                            <span class="badge bg-info me-1">{{ $item['type'] }}: {{ $item['days'] }} days</span>
                                        @endforeach
                                    @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No leave records found.</td>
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
