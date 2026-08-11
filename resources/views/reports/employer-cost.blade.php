{{-- resources/views/reports/employer-cost.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Employer Cost Report')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Employer Cost Report') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Total employer contributions and payroll costs') }}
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
                <form method="GET" action="{{ route('reports.employer-cost') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Payroll Month</label>
                            <input type="month" name="payroll_month" class="form-control" value="{{ request('payroll_month', now()->format('Y-m')) }}">
                        </div>
                        <div class="col-md-8">
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="ti ti-filter"></i> Apply
                                </button>
                                <a href="{{ route('reports.employer-cost') }}" class="btn btn-secondary me-2">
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
            <div class="col-md-4">
                <div class="card bg-primary-lt">
                    <div class="card-body">
                        <div class="text-muted">Gross Salary Total</div>
                        <div class="h2 mb-0">{{ number_format($data['Gross Salary Total'] ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning-lt">
                    <div class="card-body">
                        <div class="text-muted">Employer Contributions</div>
                        <div class="h2 mb-0">{{ number_format($data['Employer Contributions'] ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success-lt">
                    <div class="card-body">
                        <div class="text-muted">Total Employer Cost</div>
                        <div class="h2 mb-0">{{ number_format($data['Total Employer Cost'] ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Details Table --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Cost Breakdown</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td class="fw-bold">Payroll Period</td>
                            <td>{{ $data['Payroll Period'] ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Payment Date</td>
                            <td>{{ $data['Payment Date'] ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Payroll Runs Included</td>
                            <td>{{ number_format($data['Payroll Runs'] ?? 0) }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Total Employees</td>
                            <td>{{ number_format($data['Total Employees'] ?? 0) }}</td>
                        </tr>
                        <tr class="table-primary">
                            <td class="fw-bold">Gross Salary Total</td>
                            <td>{{ number_format($data['Gross Salary Total'] ?? 0, 2) }}</td>
                        </tr>
                        <tr class="table-warning">
                            <td class="fw-bold">Employer Contributions (NSSF, SDL, WCF, etc.)</td>
                            <td>{{ number_format($data['Employer Contributions'] ?? 0, 2) }}</td>
                        </tr>
                        <tr class="table-success">
                            <td class="fw-bold">TOTAL EMPLOYER COST</td>
                            <td><strong>{{ number_format($data['Total Employer Cost'] ?? 0, 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Average Cost Per Employee</td>
                            <td>{{ number_format($data['Average Cost Per Employee'] ?? 0, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
