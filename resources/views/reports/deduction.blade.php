{{-- resources/views/reports/deduction.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Deduction Analysis Report')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Deduction Analysis Report') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('PAYE, NSSF, and other deductions summary') }}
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
                <form method="GET" action="{{ route('reports.deduction') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Date From</label>
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from', now()->startOfMonth()->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date To</label>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to', now()->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-6">
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="ti ti-filter"></i> Apply
                                </button>
                                <a href="{{ route('reports.deduction') }}" class="btn btn-secondary me-2">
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
                <div class="card bg-danger-lt">
                    <div class="card-body">
                        <div class="text-muted">Total PAYE</div>
                        <div class="h2 mb-0">{{ number_format($data['Total PAYE'] ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-primary-lt">
                    <div class="card-body">
                        <div class="text-muted">Total NSSF</div>
                        <div class="h2 mb-0">{{ number_format($data['Total NSSF'] ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning-lt">
                    <div class="card-body">
                        <div class="text-muted">Loan Deductions</div>
                        <div class="h2 mb-0">{{ number_format($data['Total Loan Deductions'] ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info-lt">
                    <div class="card-body">
                        <div class="text-muted">Total Deductions</div>
                        <div class="h2 mb-0">{{ number_format($data['Total Deductions'] ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Summary Table --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Deduction Summary</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td class="fw-bold">Period</td>
                            <td>{{ $data['Period'] ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Employees Affected</td>
                            <td>{{ number_format($data['Employees Affected'] ?? 0) }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Total PAYE (Income Tax)</td>
                            <td>{{ number_format($data['Total PAYE'] ?? 0, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Total NSSF Contribution</td>
                            <td>{{ number_format($data['Total NSSF'] ?? 0, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Total Loan Deductions</td>
                            <td>{{ number_format($data['Total Loan Deductions'] ?? 0, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Total Salary Advances</td>
                            <td>{{ number_format($data['Total Salary Advances'] ?? 0, 2) }}</td>
                        </tr>
                        <tr class="table-danger">
                            <td class="fw-bold">GRAND TOTAL DEDUCTIONS</td>
                            <td><strong>{{ number_format($data['Total Deductions'] ?? 0, 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
