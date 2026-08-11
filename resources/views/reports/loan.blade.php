{{-- resources/views/reports/loan.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Loan Portfolio Report')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Loan Portfolio Report') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Active loans and repayment status') }}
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
                <form method="GET" action="{{ route('reports.loan') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="disbursed" {{ request('status') == 'disbursed' ? 'selected' : '' }}>Disbursed</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="defaulted" {{ request('status') == 'defaulted' ? 'selected' : '' }}>Defaulted</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="ti ti-filter"></i> Apply
                                </button>
                                <a href="{{ route('reports.loan') }}" class="btn btn-secondary me-2">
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
                        <div class="text-muted">Total Principal</div>
                        <div class="h2 mb-0">{{ number_format($summary['totals']['Principal Amount'] ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning-lt">
                    <div class="card-body">
                        <div class="text-muted">Total Outstanding</div>
                        <div class="h2 mb-0">{{ number_format($summary['totals']['Remaining Balance'] ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success-lt">
                    <div class="card-body">
                        <div class="text-muted">Total Repaid</div>
                        <div class="h2 mb-0">{{ number_format($summary['totals']['Paid Amount'] ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Results Table --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Loan Details</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-vcenter table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Loan ID</th>
                                <th>Employee</th>
                                <th>Loan Type</th>
                                <th>Principal</th>
                                <th>Interest</th>
                                <th>Monthly</th>
                                <th>Remaining</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $loan)
                                <tr class="table-light">
                                    <td><code>{{ $loan['Loan ID'] }}</code></td>
                                    <td>{{ $loan['Employee Name'] }}<br><small class="text-muted">{{ $loan['Employee Code'] }}</small></td>
                                    <td>{{ $loan['Loan Type'] }}</td>
                                    <td class="text-end">{{ number_format($loan['Principal Amount'], 2) }}</td>
                                    <td class="text-center">{{ $loan['Interest Rate'] }}</td>
                                    <td class="text-end">{{ number_format($loan['Monthly Installment'], 2) }}</td>
                                    <td class="text-end text-warning">{{ number_format($loan['Remaining Balance'], 2) }}</td>
                                    <td>
                                    @if($loan['Status'] == 'Disbursed')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($loan['Status'] == 'Completed')
                                        <span class="badge bg-secondary">Completed</span>
                                    @elseif($loan['Status'] == 'Defaulted')
                                        <span class="badge bg-danger">Defaulted</span>
                                    @else
                                        <span class="badge bg-info">{{ $loan['Status'] }}</span>
                                    @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No loans found.</td>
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
