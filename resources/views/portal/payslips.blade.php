{{-- resources/views/portal/payslips.blade.php --}}
@extends('layouts.portal')
@section('title', 'My Payslips')

@push('page-styles')
<style>
    .btn-orange         { background: #EF9F27; color: #fff; border: none; }
    .btn-orange:hover   { background: #4ba600; color: #fff; }
    .btn-outline-orange { color: #4ba600; border-color: #EF9F27; background: transparent; }
    .btn-outline-orange:hover { background: rgba(239,159,39,0.1); color: #4ba600; border-color: #4ba600; }

    .card { border: 0.5px solid var(--tblr-border-color, #e6e7e9); }
    .card-header { border-bottom: 0.5px solid var(--tblr-border-color, #e6e7e9); }

    .table thead th {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--tblr-muted, #6b7280);
    }
    .table tbody tr:hover { background: rgba(239,159,39,0.03); }

    .badge-paid       { background: rgba(99,153,34,0.12);  color: #3B6D11; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
    .badge-approved   { background: rgba(55,138,221,0.12); color: #185FA5; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
    .badge-processing { background: rgba(239,159,39,0.15); color: #854F0B; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }

    .net-pay-value {
        font-weight: 700;
        font-size: 14px;
        color: #EF9F27;
        font-variant-numeric: tabular-nums;
    }

    .stat-icon-wrap {
        width: 44px; height: 44px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .stat-icon-wrap.amber { background: rgba(239,159,39,0.12); }
    .stat-icon-wrap.green { background: rgba(99,153,34,0.12); }
    .stat-icon-wrap.blue  { background: rgba(55,138,221,0.12); }
</style>
@endpush

@section('content')

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle text-muted">Employee Portal</div>
                <h2 class="page-title">My Payslips</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        {{-- ============================================================ --}}
        {{-- SUMMARY STAT CARDS --}}
        {{-- ============================================================ --}}
        @if($payslips->count() > 0)
        @php
            $allPayrolls     = $payslips->getCollection();
            $latestPayroll   = $allPayrolls->first();
            $latestEp        = $latestPayroll?->employeePayrolls?->first();
            $totalNetYTD     = $allPayrolls->sum(fn($p) => $p->employeePayrolls->first()?->net_pay ?? 0);
            $paidCount       = $allPayrolls->where('status', 'paid')->count();
        @endphp
        <div class="row row-cards mb-4">

            {{-- Latest Net Pay --}}
            <div class="col-sm-6 col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap amber me-3">
                                <lord-icon src="https://cdn.lordicon.com/ynsswhvj.json" trigger="hover" colors="primary:#4ba600" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Latest Net Pay</div>
                        </div>
                        <div class="h1 mb-0" style="color:#EF9F27;font-size:1.35rem;">
                            TZS {{ $latestEp ? number_format($latestEp->net_pay, 2) : '—' }}
                        </div>
                        <div class="text-muted small mt-1">
                            {{ $latestPayroll?->payroll_month?->format('F Y') ?? '—' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- YTD Total --}}
            <div class="col-sm-6 col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap green me-3">
                                <lord-icon src="https://cdn.lordicon.com/izqdfqdl.json" trigger="hover" colors="primary:#3B6D11" state="hover-upload-2" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Total Received (this page)</div>
                        </div>
                        <div class="h1 mb-0" style="color:#639922;font-size:1.35rem;">
                            TZS {{ number_format($totalNetYTD, 2) }}
                        </div>
                        <div class="text-muted small mt-1">
                            across {{ $allPayrolls->count() }} payslip{{ $allPayrolls->count() != 1 ? 's' : '' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Paid Count --}}
            <div class="col-sm-6 col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap blue me-3">
                                <lord-icon src="https://cdn.lordicon.com/xuoapdes.json" trigger="hover" state="morph-pie-chart" colors="primary:#185FA5" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Confirmed Paid</div>
                        </div>
                        <div class="h1 mb-0" style="color:#378ADD;">{{ $paidCount }}</div>
                        <div class="text-muted small mt-1">
                            of {{ $allPayrolls->count() }} payslips on this page
                        </div>
                    </div>
                </div>
            </div>

        </div>
        @endif

        {{-- ============================================================ --}}
        {{-- PAYSLIPS TABLE --}}
        {{-- ============================================================ --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <lord-icon src="https://cdn.lordicon.com/xuoapdes.json" trigger="hover" colors="primary:#4ba600" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                    Payslip History
                </h3>
            </div>

            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Payment Date</th>
                            <th>Gross Salary</th>
                            <th>Deductions</th>
                            <th>Net Pay</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payslips as $payroll)
                            @php $ep = $payroll->employeePayrolls->first(); @endphp
                            @if($ep)
                                <tr>
                                    <td class="fw-medium">{{ $payroll->payroll_month->format('F Y') }}</td>
                                    <td class="text-muted small">
                                        {{ $payroll->payment_date?->format('d M Y') ?? '—' }}
                                    </td>
                                    <td class="text-muted">
                                        TZS {{ number_format($ep->total_earnings, 2) }}
                                    </td>
                                    <td class="text-muted">
                                        <span style="color:#A32D2D;">
                                            − TZS {{ number_format($ep->total_deductions, 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="net-pay-value">
                                            TZS {{ number_format($ep->net_pay, 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($payroll->status == 'paid')
                                            <span class="badge-paid">Paid</span>
                                        @elseif($payroll->status == 'approved')
                                            <span class="badge-approved">Approved</span>
                                        @else
                                            <span class="badge-processing">Processing</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('portal.payslip.view', $payroll->uuid) }}"
                                           class="btn btn-sm btn-outline-orange">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                                            </svg>
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="text-center py-5">
                                        <lord-icon src="https://cdn.lordicon.com/xuoapdes.json" trigger="hover" colors="primary:#d1d5db" style="width:48px;height:48px;"></lord-icon>
                                        <p class="text-muted mt-3 mb-0">No payslips available yet</p>
                                        <p class="text-muted small">Your payslips will appear here once payroll is processed</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($payslips->hasPages())
                <div class="card-footer d-flex align-items-center">
                    <p class="m-0 text-muted small">
                        Showing <strong>{{ $payslips->firstItem() }}</strong> to <strong>{{ $payslips->lastItem() }}</strong>
                        of <strong>{{ $payslips->total() }}</strong> payslips
                    </p>
                    <div class="ms-auto">
                        {{ $payslips->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </div>

    </div>{{-- /.container-xl --}}
</div>{{-- /.page-body --}}

@endsection
