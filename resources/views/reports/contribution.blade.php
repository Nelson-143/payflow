{{-- resources/views/reports/contribution.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Contribution Analysis Report')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">{{ __('Contribution Analysis Report') }}</h2>
                <div class="text-muted mt-1">{{ __('Employer contribution totals by payroll period') }}</div>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Filters</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('reports.contribution') }}">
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
                                <button type="submit" class="btn btn-primary me-2">Apply</button>
                                <a href="{{ route('reports.contribution') }}" class="btn btn-secondary me-2">Reset</a>
                                <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">Export</button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['export' => 'excel']) }}">Excel</a>
                                    <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}">CSV</a>
                                    <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['export' => 'pdf']) }}">PDF</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-teal-lt">
                    <div class="card-body">
                        <div class="text-muted">Contribution Types</div>
                        <div class="h2 mb-0">{{ $summary['total_records'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-primary-lt">
                    <div class="card-body">
                        <div class="text-muted">Employees Affected</div>
                        <div class="h2 mb-0">{{ number_format($summary['totals']['Employees Affected'] ?? 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success-lt">
                    <div class="card-body">
                        <div class="text-muted">Total Contributions</div>
                        <div class="h2 mb-0">{{ number_format($summary['totals']['Total Amount'] ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Contribution Summary</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Contribution</th>
                            <th>Code</th>
                            <th>Category</th>
                            <th class="text-end">Employees</th>
                            <th class="text-end">Total Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $row)
                            <tr>
                                <td>{{ $row['Contribution'] }}</td>
                                <td>{{ $row['Code'] }}</td>
                                <td>{{ $row['Category'] }}</td>
                                <td class="text-end">{{ number_format($row['Employees Affected']) }}</td>
                                <td class="text-end">{{ number_format($row['Total Amount'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No employer contributions found for this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
