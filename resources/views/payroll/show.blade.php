{{-- resources/views/payroll/show.blade.php --}}
@extends('layouts.tabler')

@section('title', 'Payroll Details')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    {{ __('Payroll Run') }}
                </div>
                <h2 class="page-title">
                    {{ $payrollRun->name }}
                </h2>
                <div class="text-muted mt-1">
                    {{ $payrollRun->payroll_month->format('F Y') }}
                    @if($payrollRun->period_start && $payrollRun->period_end)
                        &middot; {{ $payrollRun->period_start->format('d M Y') }} - {{ $payrollRun->period_end->format('d M Y') }}
                    @endif
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 14l-4 -4l4 -4" />
                            <path d="M5 10h11a4 4 0 1 1 0 8h-1" />
                        </svg>
                        Back to List
                    </a>
                    <a href="{{ route('payroll.payslips.bulk', $payrollRun->uuid) }}" class="btn btn-outline-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" />
                            <path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" />
                            <path d="M7 13m0 2a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2z" />
                        </svg>
                        Print All Payslips
                    </a>
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs', ['model' => $payrollRun])
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <!-- Summary Cards -->
        <div class="row row-deck row-cards mb-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="subheader">Employees</div>
                            <div class="ms-auto">
                                <span class="bg-blue text-white avatar avatar-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                        <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0">{{ $payrollRun->employee_count }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="subheader">Gross Pay</div>
                            <div class="ms-auto">
                                <span class="bg-green text-white avatar avatar-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                        <path d="M14.8 9a2 2 0 0 0 -1.8 -1h-2a2 2 0 0 0 0 4h2a2 2 0 0 1 0 4h-2a2 2 0 0 1 -1.8 -1" />
                                        <path d="M12 6v2m0 8v2" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0">{{ number_format($payrollRun->total_gross, 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="subheader">Deductions</div>
                            <div class="ms-auto">
                                <span class="bg-red text-white avatar avatar-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                        <path d="M9 12l6 0" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0 text-danger">{{ number_format($payrollRun->total_deductions, 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="subheader">Net Pay</div>
                            <div class="ms-auto">
                                <span class="bg-success text-white avatar avatar-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                        <path d="M15 8l-4 4l4 4" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0 text-success">{{ number_format($payrollRun->total_net, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status & Actions Card -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <div class="text-muted small mb-1">Current Status</div>
                                @php
                                    $statusConfig = [
                                        'draft' => ['class' => 'bg-secondary', 'icon' => 'edit', 'label' => 'Draft'],
                                        'processing' => ['class' => 'bg-info', 'icon' => 'loader', 'label' => 'Processing'],
                                        'ready' => ['class' => 'bg-warning', 'icon' => 'checklist', 'label' => 'Ready for Review'],
                                        'approved' => ['class' => 'bg-primary', 'icon' => 'check', 'label' => 'Approved'],
                                        'paid' => ['class' => 'bg-success', 'icon' => 'cash', 'label' => 'Paid'],
                                        'cancelled' => ['class' => 'bg-danger', 'icon' => 'ban', 'label' => 'Cancelled']
                                    ];
                                    $currentStatus = $statusConfig[$payrollRun->status] ?? $statusConfig['draft'];

                                    $account = auth()->user()->account;
                                    $payrollMode = $account->settings['payroll_mode'] ?? 'manual';
                                    $modeLabels = [
                                        'manual' => ['label' => 'Manual', 'class' => 'bg-azure'],
                                        'auto' => ['label' => 'Auto-Pilot', 'class' => 'bg-green'],
                                        'hybrid' => ['label' => 'Hybrid', 'class' => 'bg-orange']
                                    ];
                                    $modeInfo = $modeLabels[$payrollMode] ?? $modeLabels['manual'];
                                    $typeLabels = [
                                        'regular' => ['label' => 'Regular Payroll', 'class' => 'bg-blue'],
                                        'off_cycle' => ['label' => 'Off-cycle Payroll', 'class' => 'bg-orange'],
                                        'final_settlement' => ['label' => 'Final Settlement', 'class' => 'bg-red'],
                                    ];
                                    $typeInfo = $typeLabels[$payrollRun->payroll_type ?? 'regular'] ?? $typeLabels['regular'];
                                @endphp
                                <div class="d-flex gap-2">
                                    <span class="badge {{ $currentStatus['class'] }} fs-5 px-3 py-2">
                                        {{ $currentStatus['label'] }}
                                    </span>
                                    <span class="badge {{ $typeInfo['class'] }} fs-5 px-3 py-2">
                                        {{ $typeInfo['label'] }}
                                    </span>
                                    <span class="badge {{ $modeInfo['class'] }} fs-5 px-3 py-2" data-bs-toggle="tooltip" title="Payroll Processing Mode">
                                        {{ $modeInfo['label'] }}
                                    </span>
                                </div>
                                @if($payrollRun->payroll_reason)
                                    <div class="text-muted small mt-2">{{ $payrollRun->payroll_reason }}</div>
                                @endif
                            </div>
                            <div class="border-start ps-3">
                                <div class="text-muted small">Processed By</div>
                                <div class="fw-medium">{{ $payrollRun->processor?->name ?? 'System' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-md-end gap-2 mt-3 mt-md-0">
                            @if($payrollRun->status == 'ready')
                                <form action="{{ route('payroll.approve', $payrollRun->uuid) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#confirmModal" data-action="approve">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 12l5 5l10 -10" />
                                        </svg>
                                        Approve Payroll
                                    </button>
                                </form>
                            @endif

                            @if($payrollRun->status == 'approved')
                                <form action="{{ route('payroll.mark-as-paid', $payrollRun->uuid) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmModal" data-action="pay">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M9 12l2 2l4 -4" />
                                            <path d="M21 12a9 9 0 1 0 -9 9" />
                                        </svg>
                                        Mark as Paid
                                    </button>
                                </form>
                            @endif

                            @if($payrollRun->approved_by)
                                <div class="d-flex align-items-center text-muted small">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M9 12l2 2l4 -4" />
                                        <path d="M21 12a9 9 0 1 0 -9 9" />
                                    </svg>
                                    Approved by {{ $payrollRun->approver?->name }}
                                </div>
                            @endif

                            @if($payrollRun->paid_at)
                                <div class="d-flex align-items-center text-success small">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                        <path d="M12 7v5l3 3" />
                                    </svg>
                                    Paid on {{ $payrollRun->paid_at->format('d M Y') }}
                                </div>
                            @endif

                            @if(!in_array($payrollRun->status, ['approved', 'paid']))
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deletePayrollModal">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 7l16 0" />
                                        <path d="M10 11l0 6" />
                                        <path d="M14 11l0 6" />
                                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                    </svg>
                                    Delete Payroll
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employee Payroll Table -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Employee Details</h3>
                <div class="card-actions">
                    <div class="input-icon">
                        <span class="input-icon-addon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                <path d="M21 21l-6 -6" />
                            </svg>
                        </span>
                        <input type="text" class="form-control form-control-sm" placeholder="Search employees..." id="searchEmployees" style="width: 250px;">
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table table-striped" id="employeeTable">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th class="text-end">Basic</th>
                            <th class="text-end">Allowances</th>
                            <th class="text-end">Overtime</th>
                            <th class="text-end">Bonus</th>
                            <th class="text-end">Gross</th>
                            <th class="text-end text-danger">Deductions</th>
                            <th class="text-end text-success">Net Pay</th>
                            <th class="text-center w-1">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payrollRun->employeePayrolls as $empPayroll)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="avatar avatar-sm me-2 bg-primary-lt">{{ substr($empPayroll->employee->first_name, 0, 1) }}{{ substr($empPayroll->employee->last_name, 0, 1) }}</span>
                                    <div>
                                        <div class="font-weight-medium">{{ $empPayroll->employee->full_name }}</div>
                                        <div class="text-muted small">{{ $empPayroll->employee->employee_code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-end">{{ number_format($empPayroll->basic_salary, 2) }}</td>
                            <td class="text-end">{{ number_format($empPayroll->total_allowances, 2) }}</td>
                            <td class="text-end">{{ number_format($empPayroll->overtime_amount, 2) }}</td>
                            <td class="text-end">
                                {{ number_format($empPayroll->bonus_amount, 2) }}
                                @if(($empPayroll->manual_adjustments['bonus'] ?? 0) > 0)
                                    <div class="text-muted small">Manual: {{ number_format($empPayroll->manual_adjustments['bonus'], 2) }}</div>
                                @endif
                            </td>
                            <td class="text-end fw-bold">{{ number_format($empPayroll->gross_salary, 2) }}</td>
                            <td class="text-end text-danger">
                                {{ number_format($empPayroll->total_deductions, 2) }}
                                @if(($empPayroll->manual_adjustments['deduction'] ?? 0) > 0)
                                    <div class="text-muted small">Manual: {{ number_format($empPayroll->manual_adjustments['deduction'], 2) }}</div>
                                @endif
                            </td>
                            <td class="text-end text-success fw-bold">{{ number_format($empPayroll->net_pay, 2) }}</td>
                            <td>
                                <div class="btn-list flex-nowrap justify-content-center">
                                    @if(!in_array($payrollRun->status, ['approved', 'paid']))
                                        <button type="button"
                                                class="btn btn-white btn-sm"
                                                onclick="showAdjustModal({{ $empPayroll->id }}, @js($empPayroll->employee->full_name), {{ $empPayroll->manual_adjustments['bonus'] ?? 0 }}, {{ $empPayroll->manual_adjustments['deduction'] ?? 0 }}, @js($empPayroll->manual_adjustments['notes'] ?? ''))"
                                                data-bs-toggle="tooltip"
                                                title="One-time Bonus/Deduction">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-adjustments-dollar" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M4 10a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                <path d="M6 4v4" />
                                                <path d="M6 12v8" />
                                                <path d="M13.5 14.5c0 1.1 .9 2 2 2h1a2 2 0 1 0 0 -4h-1a2 2 0 1 1 0 -4h1c1.1 0 2 .9 2 2" />
                                                <path d="M16 7v2" />
                                                <path d="M16 16.5v2" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('payroll.process-individual', $payrollRun->uuid) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="employee_id" value="{{ $empPayroll->employee_id }}">
                                            <button type="submit" class="btn btn-white btn-sm" data-bs-toggle="tooltip" title="Re-process Individual">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-refresh" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                                                    <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('payroll.payslip', [$payrollRun->uuid, $empPayroll->employee->uuid]) }}" class="btn btn-white btn-sm" target="_blank" data-bs-toggle="tooltip" title="View Payslip">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-file-text" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                            <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                            <path d="M9 9l1 0" />
                                            <path d="M9 13l6 0" />
                                            <path d="M9 17l6 0" />
                                        </svg>
                                    </a>
                                    <button class="btn btn-white btn-sm" onclick="showBreakdown('{{ $empPayroll->id }}')" data-bs-toggle="tooltip" title="View Breakdown">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-list-details" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M13 5h8" />
                                            <path d="M13 12h8" />
                                            <path d="M13 19h8" />
                                            <path d="M3 5m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v2a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                            <path d="M3 12m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v2a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                            <path d="M3 19m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v2a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-light">
                        <tr>
                            <td class="fw-bold">Totals</td>
                            <td class="text-end fw-bold">{{ number_format($payrollRun->employeePayrolls->sum('basic_salary'), 2) }}</td>
                            <td class="text-end fw-bold">{{ number_format($payrollRun->employeePayrolls->sum('total_allowances'), 2) }}</td>
                            <td class="text-end fw-bold">{{ number_format($payrollRun->employeePayrolls->sum('overtime_amount'), 2) }}</td>
                            <td class="text-end fw-bold">{{ number_format($payrollRun->employeePayrolls->sum('bonus_amount'), 2) }}</td>
                            <td class="text-end fw-bold">{{ number_format($payrollRun->total_gross, 2) }}</td>
                            <td class="text-end fw-bold text-danger">{{ number_format($payrollRun->total_deductions, 2) }}</td>
                            <td class="text-end fw-bold text-success">{{ number_format($payrollRun->total_net, 2) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

@if(!in_array($payrollRun->status, ['approved', 'paid']))
<!-- Delete Payroll Modal -->
<div class="modal modal-blur fade" id="deletePayrollModal" tabindex="-1" aria-hidden="true">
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
                <h3>Delete this payroll?</h3>
                <div class="text-muted">This will remove the payroll run and its calculated employee payroll rows.</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn w-100" data-bs-dismiss="modal">Cancel</button>
                        </div>
                        <div class="col">
                            <form action="{{ route('payroll.destroy', $payrollRun->uuid) }}" method="POST">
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

<!-- Adjustment Modal -->
<div class="modal modal-blur fade" id="adjustModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">One-time Payroll Adjustment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="adjustForm">
                @csrf
                <div class="modal-body">
                    <div class="text-muted mb-3" id="adjustEmployeeName"></div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bonus amount</label>
                            <input type="number" class="form-control" name="bonus_adjustment" id="adjustBonus" min="0" step="0.01" value="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Deduction amount</label>
                            <input type="number" class="form-control" name="deduction_adjustment" id="adjustDeduction" min="0" step="0.01" value="0">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" id="adjustNotes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Adjustment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Breakdown Modal -->
<div class="modal modal-blur fade" id="breakdownModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Payroll Breakdown</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="breakdownContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal modal-blur fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-warning"></div>
            <div class="modal-body text-center py-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-warning icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 9v4" />
                    <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
                    <path d="M12 16h.01" />
                </svg>
                <h3>Confirm Action</h3>
                <div class="text-muted" id="confirmMessage">Are you sure you want to proceed?</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn w-100" data-bs-dismiss="modal">Cancel</button>
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-primary w-100" id="confirmActionBtn">Proceed</button>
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
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Search functionality
        document.getElementById('searchEmployees').addEventListener('keyup', function() {
            var filter = this.value.toLowerCase();
            var rows = document.querySelectorAll('#employeeTable tbody tr');

            rows.forEach(function(row) {
                var text = row.textContent.toLowerCase();
                row.style.display = text.indexOf(filter) > -1 ? '' : 'none';
            });
        });
    });

    function showBreakdown(employeePayrollId) {
        const modal = new bootstrap.Modal(document.getElementById('breakdownModal'));
        const content = document.getElementById('breakdownContent');

        content.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>';
        modal.show();

        fetch(`/payroll/breakdown/${employeePayrollId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let html = `
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-header bg-primary text-white py-2">
                                        <strong>Earnings</strong>
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table table-sm card-table mb-0">
                                            <tr><td class="ps-3">Basic Salary</td><td class="text-end pe-3">${formatMoney(data.basic_salary)}</td></tr>
                                            <tr><td class="ps-3">Allowances</td><td class="text-end pe-3">${formatMoney(data.total_allowances)}</td></tr>
                                            <tr><td class="ps-3">Overtime</td><td class="text-end pe-3">${formatMoney(data.overtime_amount)}</td></tr>
                                            <tr><td class="ps-3">Bonuses</td><td class="text-end pe-3">${formatMoney(data.bonus_amount)}</td></tr>
                                            <tr class="bg-primary-lt fw-bold"><td class="ps-3">Gross Salary</td><td class="text-end pe-3">${formatMoney(data.gross_salary)}</td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-header bg-danger text-white py-2">
                                        <strong>Deductions</strong>
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table table-sm card-table mb-0">
                                            ${data.deduction_breakdown.map(d => `<tr><td class="ps-3">${d.name}</td><td class="text-end pe-3">${formatMoney(d.amount)}</td></tr>`).join('')}
                                            <tr class="bg-danger-lt fw-bold text-danger"><td class="ps-3">Total Deductions</td><td class="text-end pe-3">${formatMoney(data.total_deductions)}</td></tr>
                                            <tr class="bg-success-lt fw-bold text-success"><td class="ps-3">Net Pay</td><td class="text-end pe-3">${formatMoney(data.net_pay)}</td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    if (data.employer_contributions && data.employer_contributions.length > 0) {
                        html += `
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header bg-info text-white py-2">
                                            <strong>Employer Contributions</strong>
                                        </div>
                                        <div class="card-body p-0">
                                            <table class="table table-sm card-table mb-0">
                                                ${data.employer_contributions.map(c => `<tr><td class="ps-3">${c.name}</td><td class="text-end pe-3">${formatMoney(c.amount)}</td></tr>`).join('')}
                                                <tr class="bg-info-lt fw-bold"><td class="ps-3">Total Employer Cost</td><td class="text-end pe-3">${formatMoney(data.total_employer_cost)}</td></tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    }

                    content.innerHTML = html;
                } else {
                    content.innerHTML = '<div class="alert alert-danger">Error loading breakdown data</div>';
                }
            })
            .catch(error => {
                content.innerHTML = '<div class="alert alert-danger">Error loading breakdown</div>';
            });
    }

    function formatMoney(value) {
        return new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(value);
    }

    function showAdjustModal(employeePayrollId, employeeName, bonus, deduction, notes) {
        document.getElementById('adjustForm').action = `{{ url('/payroll/' . $payrollRun->uuid . '/employee-payroll') }}/${employeePayrollId}/adjust`;
        document.getElementById('adjustEmployeeName').textContent = employeeName;
        document.getElementById('adjustBonus').value = bonus || 0;
        document.getElementById('adjustDeduction').value = deduction || 0;
        document.getElementById('adjustNotes').value = notes || '';
        new bootstrap.Modal(document.getElementById('adjustModal')).show();
    }

    // Confirmation modal handler
    document.addEventListener('DOMContentLoaded', function() {
        var confirmModal = document.getElementById('confirmModal');
        if (confirmModal) {
            confirmModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;
                var action = button.getAttribute('data-action');
                var message = document.getElementById('confirmMessage');
                var confirmBtn = document.getElementById('confirmActionBtn');

                if (action === 'approve') {
                    message.textContent = 'Are you sure you want to approve this payroll? This will lock the payroll for editing.';
                    confirmBtn.className = 'btn btn-success w-100';
                    confirmBtn.textContent = 'Approve';
                } else if (action === 'pay') {
                    message.textContent = 'Are you sure you want to mark this payroll as paid? This action cannot be undone.';
                    confirmBtn.className = 'btn btn-primary w-100';
                    confirmBtn.textContent = 'Mark as Paid';
                }
            });
        }
    });
</script>
@endpush
