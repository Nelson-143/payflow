{{-- resources/views/reports/payroll.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Payroll Report')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Payroll Report') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Monthly payroll summary with breakdown') }}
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
                <form method="GET" action="{{ route('reports.payroll') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Payroll Month</label>
                            <input type="month" name="payroll_month" class="form-control" value="{{ request('payroll_month', now()->format('Y-m')) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Branch</label>
                            <select name="branch_id" class="form-select">
                                <option value="">All Branches</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="ti ti-filter"></i> Apply
                                </button>
                                <a href="{{ route('reports.payroll') }}" class="btn btn-secondary me-2">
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

        {{-- Summary Cards --}}
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary-lt">
                    <div class="card-body">
                        <div class="text-muted">Total Gross Salary</div>
                        <div class="h2 mb-0">{{ number_format($summary['totals']['Gross Salary'] ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger-lt">
                    <div class="card-body">
                        <div class="text-muted">Total Deductions</div>
                        <div class="h2 mb-0">{{ number_format($summary['totals']['Total Deductions'] ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success-lt">
                    <div class="card-body">
                        <div class="text-muted">Total Net Pay</div>
                        <div class="h2 mb-0">{{ number_format($summary['totals']['Net Pay'] ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info-lt">
                    <div class="card-body">
                        <div class="text-muted">Employees Processed</div>
                        <div class="h2 mb-0">{{ $summary['total_records'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Results Table --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Payroll Details</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-vcenter table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Employee Code</th>
                                <th>Employee Name</th>
                                <th>Basic Salary</th>
                                <th>Allowances</th>
                                <th>Overtime</th>
                                <th>Gross Salary</th>
                                <th>Deductions</th>
                                <th>Net Pay</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $record)
                                <tr class="table-light">
                                    <td><strong>{{ $record['Employee Code'] }}</strong></td>
                                    <td>{{ $record['Employee Name'] }}</td>
                                    <td class="text-end">{{ number_format($record['Basic Salary'], 2) }}</td>
                                    <td class="text-end">{{ number_format($record['Allowances'], 2) }}</td>
                                    <td class="text-end">{{ number_format($record['Overtime'], 2) }}</td>
                                    <td class="text-end fw-bold">{{ number_format($record['Gross Salary'], 2) }}</td>
                                    <td class="text-end text-danger">{{ number_format($record['Total Deductions'], 2) }}</td>
                                    <td class="text-end fw-bold text-success">{{ number_format($record['Net Pay'], 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No payroll records found.</td>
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
