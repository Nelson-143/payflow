{{-- resources/views/payslip-manager/index.blade.php --}}
@extends('layouts.tabler')

@section('title', 'Payslip Manager')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    {{ __('Payroll Documents') }}
                </div>
                <h2 class="page-title">
                    {{ __('Payslip Manager') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('View, download, and distribute employee payslips') }}
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                <path d="M12 11l0 6" />
                                <path d="M9 14l6 0" />
                            </svg>
                            Generate Payslips
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            @forelse($generatablePayrollRuns as $run)
                                <a class="dropdown-item" href="{{ route('payslip-manager.generate', $run->uuid) }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                        <path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                        <path d="M5 17h-2v-11a1 1 0 0 1 1 -1h9v12h-5" />
                                        <path d="M19 17h2v-6h-7v-2" />
                                    </svg>
                                    <span>
                                        {{ $run->name }}
                                        <span class="badge bg-muted-lt ms-1">{{ ucfirst(str_replace('_', ' ', $run->payroll_type ?? 'regular')) }}</span>
                                        <span class="badge bg-blue-lt ms-1">{{ ucfirst($run->status) }}</span>
                                        @if($run->period_start && $run->period_end)
                                            <small class="d-block text-muted">{{ $run->period_start->format('d M Y') }} to {{ $run->period_end->format('d M Y') }}</small>
                                        @endif
                                    </span>
                                </a>
                            @empty
                                <span class="dropdown-item text-muted">No completed payrolls available</span>
                            @endforelse
                        </div>
                    </div>
                    <a href="{{ route('payslip-templates.index') }}" class="btn btn-outline-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 4m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v1a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                            <path d="M4 13m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                            <path d="M14 4m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                            <path d="M14 15m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v1a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                        </svg>
                        Templates
                    </a>
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <!-- Statistics Cards -->
        <div class="row row-deck row-cards mb-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="subheader">Total Payslips</div>
                            <div class="ms-auto">
                                <span class="bg-primary text-white avatar avatar-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0">{{ $stats['total'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="subheader">Sent</div>
                            <div class="ms-auto">
                                <span class="bg-success text-white avatar avatar-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10 14l11 -11" />
                                        <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0 text-success">{{ $stats['sent'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="subheader">Pending</div>
                            <div class="ms-auto">
                                <span class="bg-warning text-white avatar avatar-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 9v4" />
                                        <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
                                        <path d="M12 16h.01" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0 text-warning">{{ $stats['unsent'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="subheader">This Month</div>
                            <div class="ms-auto">
                                <span class="bg-info text-white avatar avatar-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" />
                                        <path d="M16 3v4" />
                                        <path d="M8 3v4" />
                                        <path d="M4 11h16" />
                                        <path d="M11 15h1" />
                                        <path d="M12 15v3" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0 text-info">{{ $stats['this_month'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Compact Filters -->
        <div class="card card-sm mb-3">
            <div class="card-body">
                <form method="GET" class="row g-2 align-items-end" id="filterForm">
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Payroll Period</label>
                        <select name="payroll_run_id" class="form-select form-select-sm">
                            <option value="">All Periods</option>
                            @foreach($payrollRuns as $run)
                                <option value="{{ $run->id }}" {{ request('payroll_run_id') == $run->id ? 'selected' : '' }}>
                                    {{ $run->name }}
                                    @if($run->period_start && $run->period_end)
                                        ({{ $run->period_start->format('d M') }} to {{ $run->period_end->format('d M Y') }})
                                    @endif
                                    - {{ ucfirst(str_replace('_', ' ', $run->payroll_type ?? 'regular')) }}
                                    - {{ ucfirst($run->status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Employee</label>
                        <select name="employee_id" class="form-select form-select-sm">
                            <option value="">All Employees</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                            <option value="unsent" {{ request('status') == 'unsent' ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted">Search</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Name or code..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                            <a href="{{ route('payslip-manager.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Bulk Actions Bar -->
        <div class="card card-sm mb-3 bg-light border-0">
            <div class="card-body py-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" id="selectAll">
                        <label class="form-check-label small" for="selectAll">Select All</label>
                    </div>
                    <div class="vr"></div>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-primary" id="bulkDownloadBtn" disabled>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                <path d="M7 11l5 5l5 -5" />
                                <path d="M12 4l0 12" />
                            </svg>
                            <span class="d-none d-sm-inline ms-1">Download ZIP</span>
                            <span class="badge bg-white text-primary ms-1" id="downloadCount" style="display: none;">0</span>
                        </button>
                        <button class="btn btn-success" id="bulkSendBtn" disabled>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10 14l11 -11" />
                                <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                            </svg>
                            <span class="d-none d-sm-inline ms-1">Send</span>
                            <span class="badge bg-white text-success ms-1" id="sendCount" style="display: none;">0</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payslips Table -->
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table table-striped" id="payslipTable">
                    <thead>
                        <tr>
                            <th class="w-1 pe-0">
                                <input class="form-check-input m-0 align-middle" type="checkbox" id="selectAllHeader">
                            </th>
                            <th>Employee</th>
                            <th>Period</th>
                            <th class="text-end">Net Pay</th>
                            <th>Template</th>
                            <th>Status</th>
                            <th class="text-end">Generated</th>
                            <th class="text-center w-1">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payslips as $payslip)
                        <tr data-payslip-id="{{ $payslip->id }}">
                            <td class="pe-0">
                                <input class="form-check-input m-0 align-middle payslip-checkbox" type="checkbox" value="{{ $payslip->id }}">
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="avatar avatar-sm bg-primary-lt me-2">
                                        {{ strtoupper(substr($payslip->employee->first_name ?? 'A', 0, 1)) }}{{ strtoupper(substr($payslip->employee->last_name ?? 'B', 0, 1)) }}
                                    </span>
                                    <div>
                                        <div class="font-weight-medium">{{ $payslip->employee->full_name }}</div>
                                        <div class="text-muted small">{{ $payslip->employee->employee_code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="font-weight-medium">
                                    {{ $payslip->payrollRun->payroll_month->format('M Y') }}
                                    @if($payslip->payrollRun->payroll_month->isSameMonth(now()))
                                        <span class="badge bg-green-lt ms-1">Current</span>
                                    @else
                                        <span class="badge bg-muted-lt ms-1">Historical</span>
                                    @endif
                                </div>
                                <div class="text-muted small">
                                    @if($payslip->payrollRun->period_start && $payslip->payrollRun->period_end)
                                        {{ $payslip->payrollRun->period_start->format('d M') }} to {{ $payslip->payrollRun->period_end->format('d M Y') }}
                                    @else
                                        #{{ $payslip->payrollRun->id }}
                                    @endif
                                </div>
                                <div class="text-muted small">
                                    {{ ucfirst(str_replace('_', ' ', $payslip->payrollRun->payroll_type ?? 'regular')) }}
                                </div>
                            </td>
                            <td class="text-end">
                                <span class="font-weight-bold">{{ number_format($payslip->employeePayroll->net_pay ?? 0, 2) }}</span>
                            </td>
                            <td>
                                <span class="badge badge-outline text-muted">{{ $payslip->template->name ?? 'Default' }}</span>
                            </td>
                            <td>
                                @if($payslip->is_sent)
                                    <span class="badge bg-success">Sent</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                                @if($payslip->viewed_at)
                                    <span class="badge bg-info ms-1">Viewed</span>
                                @endif
                            </td>
                            <td class="text-end text-muted small">
                                {{ $payslip->created_at->format('d M Y') }}
                            </td>
                            <td>
                                <div class="btn-list flex-nowrap justify-content-center">
                                    <button class="btn btn-white btn-sm view-payslip" data-uuid="{{ $payslip->uuid }}" data-bs-toggle="tooltip" title="Preview">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eye" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M12 12m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                            <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                                        </svg>
                                    </button>
                                    <a href="{{ route('payslip-manager.download', $payslip->uuid) }}" class="btn btn-white btn-sm" data-bs-toggle="tooltip" title="Download">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-download" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                            <path d="M7 11l5 5l5 -5" />
                                            <path d="M12 4l0 12" />
                                        </svg>
                                    </a>
                                    <button class="btn btn-white btn-sm send-single {{ $payslip->is_sent ? 'disabled' : '' }}"
                                            data-uuid="{{ $payslip->uuid }}"
                                            {{ $payslip->is_sent ? 'disabled' : '' }}
                                            data-bs-toggle="tooltip"
                                            title="{{ $payslip->is_sent ? 'Already sent' : 'Send to employee' }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-send" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M10 14l11 -11" />
                                            <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="empty">
                                    <div class="empty-img">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-file-x" width="64" height="64" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                            <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                            <path d="M10 12l4 4m0 -4l-4 4" />
                                        </svg>
                                    </div>
                                    <p class="empty-title h3">No payslips found</p>
                                    <p class="empty-subtitle text-muted">
                                        Generate payslips from a completed payroll run.
                                    </p>
                                    <div class="empty-action">
                                        <div class="dropdown">
                                            <button class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                                Generate Payslips
                                            </button>
                                            <div class="dropdown-menu">
                                                @forelse($generatablePayrollRuns as $run)
                                                    <a class="dropdown-item" href="{{ route('payslip-manager.generate', $run->uuid) }}">
                                                        {{ $run->name }}
                                                        @if($run->period_start && $run->period_end)
                                                            <small class="d-block text-muted">{{ $run->period_start->format('d M Y') }} to {{ $run->period_end->format('d M Y') }}</small>
                                                        @endif
                                                    </a>
                                                @empty
                                                    <span class="dropdown-item text-muted">No completed payrolls</span>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($payslips->hasPages())
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted">
                    Showing <span>{{ $payslips->firstItem() }}</span> to <span>{{ $payslips->lastItem() }}</span> of <span>{{ $payslips->total() }}</span> entries
                </p>
                <ul class="pagination m-0 ms-auto">
                    {{ $payslips->links('pagination::bootstrap-4') }}
                </ul>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Payslip Preview Modal -->
<div class="modal modal-blur fade" id="payslipPreviewModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                    </svg>
                    Payslip Preview
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-light" id="payslipPreviewContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2 text-muted">Loading payslip...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" class="btn btn-primary" id="downloadPayslipBtn" style="display: none;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                        <path d="M7 11l5 5l5 -5" />
                        <path d="M12 4l0 12" />
                    </svg>
                    Download PDF
                </a>
                <button type="button" class="btn btn-success" id="sendPayslipBtn" style="display: none;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M10 14l11 -11" />
                        <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                    </svg>
                    Send to Employee
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Send Confirmation Modal -->
<div class="modal modal-blur fade" id="sendConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-success"></div>
            <div class="modal-body text-center py-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-success icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 14l11 -11" />
                    <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                </svg>
                <h3>Send Payslip?</h3>
                <div class="text-muted">This payslip will be emailed to the employee.</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn w-100" data-bs-dismiss="modal">Cancel</button>
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-success w-100" id="confirmSendBtn">Send Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Send Confirmation Modal -->
<div class="modal modal-blur fade" id="bulkSendModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-success"></div>
            <div class="modal-body text-center py-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-success icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 14l11 -11" />
                    <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                </svg>
                <h3>Bulk Send</h3>
                <div class="text-muted" id="bulkSendMessage">Send selected payslips to employees?</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn w-100" data-bs-dismiss="modal">Cancel</button>
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-success w-100" id="confirmBulkSendBtn">Send All</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let currentPayslipUuid = null;

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Select All functionality
        const selectAll = document.getElementById('selectAll');
        const selectAllHeader = document.getElementById('selectAllHeader');
        const checkboxes = document.querySelectorAll('.payslip-checkbox');
        const bulkDownloadBtn = document.getElementById('bulkDownloadBtn');
        const bulkSendBtn = document.getElementById('bulkSendBtn');
        const downloadCount = document.getElementById('downloadCount');
        const sendCount = document.getElementById('sendCount');

        function updateBulkButtons() {
            const checked = document.querySelectorAll('.payslip-checkbox:checked').length;
            const disabled = checked === 0;

            bulkDownloadBtn.disabled = disabled;
            bulkSendBtn.disabled = disabled;

            if (checked > 0) {
                downloadCount.textContent = checked;
                downloadCount.style.display = 'inline';
                sendCount.textContent = checked;
                sendCount.style.display = 'inline';
            } else {
                downloadCount.style.display = 'none';
                sendCount.style.display = 'none';
            }
        }

        selectAll?.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = this.checked);
            if (selectAllHeader) selectAllHeader.checked = this.checked;
            updateBulkButtons();
        });

        selectAllHeader?.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = this.checked);
            if (selectAll) selectAll.checked = this.checked;
            updateBulkButtons();
        });

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateBulkButtons);
        });

        // View Payslip Preview
        document.querySelectorAll('.view-payslip').forEach(btn => {
            btn.addEventListener('click', function() {
                const uuid = this.dataset.uuid;
                currentPayslipUuid = uuid;
                const modal = new bootstrap.Modal(document.getElementById('payslipPreviewModal'));
                const content = document.getElementById('payslipPreviewContent');
                const downloadBtn = document.getElementById('downloadPayslipBtn');
                const sendBtn = document.getElementById('sendPayslipBtn');

                content.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2 text-muted">Loading payslip...</p></div>';
                downloadBtn.style.display = 'none';
                sendBtn.style.display = 'none';
                downloadBtn.href = '#';

                modal.show();

                fetch(`/payslip-manager/${uuid}/preview-html`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        content.innerHTML = `<div class="p-3">${data.html}</div>`;
                        downloadBtn.href = `/payslip-manager/${uuid}/download`;
                        downloadBtn.style.display = 'inline-flex';
                        sendBtn.style.display = 'inline-flex';
                    } else {
                        content.innerHTML = '<div class="alert alert-danger m-3">Error loading payslip preview</div>';
                    }
                })
                .catch(error => {
                    content.innerHTML = '<div class="alert alert-danger m-3">Error loading payslip</div>';
                });
            });
        });

        // Download from modal
        // Handled by link href

        // Send from modal
        document.getElementById('sendPayslipBtn')?.addEventListener('click', function() {
            if (currentPayslipUuid) {
                const confirmModal = new bootstrap.Modal(document.getElementById('sendConfirmModal'));
                confirmModal.show();
            }
        });

        // Confirm single send
        document.getElementById('confirmSendBtn')?.addEventListener('click', function() {
            if (!currentPayslipUuid) return;

            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';

            fetch(`/payslip-manager/${currentPayslipUuid}/send`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                bootstrap.Modal.getInstance(document.getElementById('sendConfirmModal')).hide();
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error sending payslip');
                    btn.disabled = false;
                    btn.textContent = 'Send Now';
                }
            })
            .catch(error => {
                alert('Error sending payslip');
                btn.disabled = false;
                btn.textContent = 'Send Now';
            });
        });

        // Single send from table
        document.querySelectorAll('.send-single:not(.disabled)').forEach(btn => {
            btn.addEventListener('click', function() {
                currentPayslipUuid = this.dataset.uuid;
                const confirmModal = new bootstrap.Modal(document.getElementById('sendConfirmModal'));
                confirmModal.show();
            });
        });

        // Bulk Download
        bulkDownloadBtn?.addEventListener('click', function() {
            const selectedIds = Array.from(document.querySelectorAll('.payslip-checkbox:checked'))
                .map(cb => cb.value);

            if (selectedIds.length === 0) return;

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("payslip-manager.bulk-download") }}';
            form.innerHTML = `@csrf`;
            selectedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'payslip_ids[]';
                input.value = id;
                form.appendChild(input);
            });
            document.body.appendChild(form);
            form.submit();
        });

        // Bulk Send
        bulkSendBtn?.addEventListener('click', function() {
            const selectedIds = Array.from(document.querySelectorAll('.payslip-checkbox:checked'))
                .map(cb => cb.value);

            if (selectedIds.length === 0) return;

            document.getElementById('bulkSendMessage').textContent = `Send ${selectedIds.length} payslip(s) to employees?`;
            const bulkSendModal = new bootstrap.Modal(document.getElementById('bulkSendModal'));
            bulkSendModal.show();

            document.getElementById('confirmBulkSendBtn').onclick = function() {
                const btn = this;
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';

                fetch('{{ route("payslip-manager.bulk-send") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ payslip_ids: selectedIds })
                })
                .then(response => response.json())
                .then(data => {
                    bulkSendModal.hide();
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Error sending payslips');
                        btn.disabled = false;
                        btn.textContent = 'Send All';
                    }
                })
                .catch(error => {
                    alert('Error sending payslips');
                    btn.disabled = false;
                    btn.textContent = 'Send All';
                });
            };
        });
    });
</script>
@endpush
