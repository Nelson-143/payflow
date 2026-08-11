{{-- resources/views/payroll/index.blade.php --}}
@extends('layouts.tabler')

@section('title', 'Payroll Runs')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    {{ __('Payroll Management') }}
                </div>
                <h2 class="page-title">
                    {{ __('Payroll Runs') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Manage and process payroll for all employees') }}
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('payroll.create') }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        {{ __('Run New Payroll') }}
                    </a>
                    <a href="{{ route('payroll.create') }}" class="btn btn-primary d-sm-none btn-icon" aria-label="Run New Payroll">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <!-- Stats Cards -->
        <div class="row row-deck row-cards mb-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Runs</div>
                        </div>
                        <div class="h1 mb-0">{{ $payrollRuns->total() ?? 0 }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">This Month</div>
                            <span class="badge bg-green ms-auto">Active</span>
                        </div>
                        <div class="h1 mb-0">
                            @php
                                $thisMonth = $payrollRuns->filter(function($run) {
                                    return $run->payroll_month->isCurrentMonth();
                                })->count();
                            @endphp
                            {{ $thisMonth }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Net</div>
                        </div>
                        <div class="h1 mb-0">
                            @php
                                $totalNet = $payrollRuns->sum('total_net');
                            @endphp
                            {{ number_format($totalNet, 0) }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Pending</div>
                        </div>
                        <div class="h1 mb-0">
                            @php
                                $pending = $payrollRuns->whereIn('status', ['draft', 'processing', 'ready'])->count();
                            @endphp
                            {{ $pending }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Compact Filters -->
        <div class="card card-sm mb-3">
            <div class="card-body">
                <form id="filter-form" class="row g-2 align-items-center">
                    <div class="col-auto">
                        <select class="form-select form-select-sm" name="status" style="width: 140px;">
                            <option value="">All Statuses</option>
                            <option value="draft">Draft</option>
                            <option value="processing">Processing</option>
                            <option value="ready">Ready</option>
                            <option value="approved">Approved</option>
                            <option value="paid">Paid</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <select class="form-select form-select-sm" name="mode" style="width: 120px;">
                            <option value="">All Modes</option>
                            <option value="manual">Manual</option>
                            <option value="auto">Auto</option>
                            <option value="hybrid">Hybrid</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <input type="date" class="form-control form-control-sm" name="date_from" placeholder="From" style="width: 130px;">
                    </div>
                    <div class="col-auto">
                        <input type="date" class="form-control form-control-sm" name="date_to" placeholder="To" style="width: 130px;">
                    </div>
                    <div class="col-auto ms-auto">
                        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                        <a href="#" class="btn btn-outline-secondary btn-sm" onclick="document.getElementById('filter-form').reset(); return false;">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Main Table Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Payroll History</h3>
                <div class="card-actions">
                    <div class="btn-group">
                        <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-download" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                <path d="M7 11l5 5l5 -5" />
                                <path d="M12 4l0 12" />
                            </svg>
                            Export
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">Export as CSV</a></li>
                            <li><a class="dropdown-item" href="#">Export as Excel</a></li>
                            <li><a class="dropdown-item" href="#">Export as PDF</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card-body border-bottom py-3">
                <div class="d-flex">
                    <div class="text-muted">
                        Show
                        <div class="mx-2 d-inline-block">
                            <select class="form-select form-select-sm" style="width: 70px;" onchange="window.location.href = '?per_page=' + this.value">
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                        entries
                    </div>
                    <div class="ms-auto text-muted">
                        Search:
                        <div class="ms-2 d-inline-block">
                            <input type="text" class="form-control form-control-sm" aria-label="Search payroll" placeholder="Search...">
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th class="w-1 text-center">#</th>
                            <th>Payroll Period</th>
                            <th>Payment Date</th>
                            <th class="text-center">Employees</th>
                            <th class="text-end">Gross</th>
                            <th class="text-end">Deductions</th>
                            <th class="text-end">Net Pay</th>
                            <th>Status</th>
                            <th>Mode</th>
                            <th>Type</th>
                            <th class="text-center w-1">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payrollRuns as $payroll)
                        <tr>
                            <td class="text-center text-muted">{{ $loop->iteration + ($payrollRuns->currentPage() - 1) * $payrollRuns->perPage() }}</td>
                            <td>
                                <div class="d-flex py-1 align-items-center">
                                    <div class="flex-fill">
                                        <div class="font-weight-medium">{{ $payroll->payroll_month->format('F Y') }}</div>
                                        <div class="text-muted small">
                                            {{ optional($payroll->period_start)->format('d M Y') ?? $payroll->payroll_month->copy()->startOfMonth()->format('d M Y') }}
                                            -
                                            {{ optional($payroll->period_end)->format('d M Y') ?? $payroll->payroll_month->copy()->endOfMonth()->format('d M Y') }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex py-1 align-items-center">
                                    <div class="flex-fill">
                                        <div>{{ $payroll->payment_date->format('d M Y') }}</div>
                                        <div class="text-muted small">{{ $payroll->payment_date->diffForHumans() }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-blue-lt">{{ $payroll->employee_count }}</span>
                            </td>
                            <td class="text-end font-weight-medium">
                                {{ number_format($payroll->total_gross, 2) }}
                            </td>
                            <td class="text-end text-danger">
                                {{ number_format($payroll->total_deductions, 2) }}
                            </td>
                            <td class="text-end text-success font-weight-bold">
                                {{ number_format($payroll->total_net, 2) }}
                            </td>
                            <td>
                                @php
                                    $statusClasses = [
                                        'draft' => 'bg-secondary',
                                        'processing' => 'bg-info',
                                        'ready' => 'bg-warning',
                                        'approved' => 'bg-primary',
                                        'paid' => 'bg-success',
                                        'cancelled' => 'bg-danger'
                                    ];
                                    $statusLabels = [
                                        'draft' => 'Draft',
                                        'processing' => 'Processing',
                                        'ready' => 'Ready',
                                        'approved' => 'Approved',
                                        'paid' => 'Paid',
                                        'cancelled' => 'Cancelled'
                                    ];
                                @endphp
                                <span class="badge {{ $statusClasses[$payroll->status] ?? 'bg-secondary' }}">
                                    {{ $statusLabels[$payroll->status] ?? ucfirst($payroll->status) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $modeClasses = [
                                        'manual' => 'bg-primary',
                                        'auto' => 'bg-success',
                                        'hybrid' => 'bg-warning'
                                    ];
                                    $modeLabels = [
                                        'manual' => 'Manual',
                                        'auto' => 'Auto',
                                        'hybrid' => 'Hybrid'
                                    ];
                                @endphp
                                <span class="badge badge-outline {{ $modeClasses[$payroll->run_mode] ?? 'bg-secondary' }}">
                                    {{ $modeLabels[$payroll->run_mode] ?? ucfirst($payroll->run_mode) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $typeClasses = [
                                        'regular' => 'bg-blue-lt',
                                        'off_cycle' => 'bg-orange-lt',
                                        'final_settlement' => 'bg-red-lt',
                                    ];
                                    $typeLabels = [
                                        'regular' => 'Regular',
                                        'off_cycle' => 'Off-cycle',
                                        'final_settlement' => 'Final settlement',
                                    ];
                                @endphp
                                <span class="badge {{ $typeClasses[$payroll->payroll_type ?? 'regular'] ?? 'bg-secondary-lt' }}">
                                    {{ $typeLabels[$payroll->payroll_type ?? 'regular'] ?? ucfirst(str_replace('_', ' ', $payroll->payroll_type ?? 'regular')) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-list flex-nowrap justify-content-center">
                                    <a href="{{ route('payroll.show', $payroll->uuid) }}" class="btn btn-white btn-sm" data-bs-toggle="tooltip" title="View Details">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eye" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M12 12m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                            <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                                        </svg>
                                    </a>

                                    @if(!in_array($payroll->status, ['approved', 'paid']))
                                    <button type="button" class="btn btn-white btn-sm text-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $payroll->id }}" title="Delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M4 7l16 0" />
                                            <path d="M10 11l0 6" />
                                            <path d="M14 11l0 6" />
                                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                        </svg>
                                    </button>

                                    <!-- Delete Modal -->
                                    <div class="modal modal-blur fade" id="deleteModal{{ $payroll->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                <div class="modal-status bg-danger"></div>
                                                <div class="modal-body text-center py-4">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M12 9v4" />
                                                        <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
                                                        <path d="M12 16h.01" />
                                                    </svg>
                                                    <h3>Are you sure?</h3>
                                                    <div class="text-muted">Do you really want to delete this payroll run? This action cannot be undone.</div>
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="w-100">
                                                        <div class="row">
                                                            <div class="col">
                                                                <button type="button" class="btn w-100" data-bs-dismiss="modal">Cancel</button>
                                                            </div>
                                                            <div class="col">
                                                                <form action="{{ route('payroll.destroy', $payroll->uuid) }}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger w-100">Delete</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-4">
                                <div class="empty">
                                    <div class="empty-img">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-cash-off" width="64" height="64" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M13 9h6a2 2 0 0 1 2 2v6m-2 2h-10m-2 -2v-6a2 2 0 0 1 2 -2" />
                                            <path d="M12.582 12.59l-6.583 6.59a2 2 0 0 1 -2.827 -2.828l6.582 -6.59" />
                                            <path d="M17 9v-1a2 2 0 0 0 -2 -2h-6m-4 0l-2.5 2.5" />
                                            <path d="M6 10v1" />
                                            <path d="M3 3l18 18" />
                                        </svg>
                                    </div>
                                    <p class="empty-title h3">No payroll runs found</p>
                                    <p class="empty-subtitle text-muted">
                                        Get started by creating your first payroll run.
                                    </p>
                                    <div class="empty-action">
                                        <a href="{{ route('payroll.create') }}" class="btn btn-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                <line x1="5" y1="12" x2="19" y2="12" />
                                            </svg>
                                            Run New Payroll
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($payrollRuns->hasPages())
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted">
                    Showing <span>{{ $payrollRuns->firstItem() }}</span> to <span>{{ $payrollRuns->lastItem() }}</span> of <span>{{ $payrollRuns->total() }}</span> entries
                </p>
                <ul class="pagination m-0 ms-auto">
                    {{ $payrollRuns->links('pagination::bootstrap-4') }}
                </ul>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>
@endpush
