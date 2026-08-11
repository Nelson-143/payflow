{{-- resources/views/portal/loans.blade.php --}}
@extends('layouts.portal')
@section('title', 'My Loans')

@push('page-styles')
<style>
    .stat-icon-wrap {
        width: 44px; height: 44px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .stat-icon-wrap.amber { background: rgba(239,159,39,0.12); }
    .stat-icon-wrap.blue  { background: rgba(55,138,221,0.12); }
    .stat-icon-wrap.green { background: rgba(99,153,34,0.12); }
    .stat-icon-wrap.red   { background: rgba(226,75,74,0.12); }

    .badge-pending   { background: rgba(239,159,39,0.15); color: #854F0B; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
    .badge-approved  { background: rgba(55,138,221,0.12);  color: #185FA5; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
    .badge-active    { background: rgba(99,153,34,0.12);   color: #3B6D11; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
    .badge-completed { background: rgba(136,135,128,0.12); color: #5F5E5A; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
    .badge-rejected  { background: rgba(226,75,74,0.12);   color: #A32D2D; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }

    .btn-orange         { background: #EF9F27; color: #fff; border: none; }
    .btn-orange:hover   { background: #4ba600; color: #fff; }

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

    .repayment-bar {
        height: 5px;
        border-radius: 99px;
        background: rgba(239,159,39,0.12);
        overflow: hidden;
        margin-top: 4px;
    }
    .repayment-bar-fill {
        height: 100%;
        border-radius: 99px;
        background: #EF9F27;
    }

    .loan-amount-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 13px;
        font-weight: 600;
        color: #4ba600;
        background: rgba(239,159,39,0.1);
        padding: 2px 8px;
        border-radius: 6px;
    }
</style>
@endpush

@section('content')

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle text-muted">Employee Portal</div>
                <h2 class="page-title">My Loans</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        {{-- ============================================================ --}}
        {{-- SUMMARY STAT CARDS --}}
        {{-- ============================================================ --}}
        <div class="row row-cards mb-4">

            {{-- Total Applications --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap blue me-3">
                                <lord-icon src="https://cdn.lordicon.com/hnzvpwtz.json" trigger="hover" state="morph-card" colors="primary:#185FA5" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Total Applications</div>
                        </div>
                        <div class="h1 mb-0" style="color:#378ADD;">{{ $loans->total() }}</div>
                        <div class="text-muted small mt-1">all time</div>
                    </div>
                </div>
            </div>

            {{-- Outstanding Balance --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap amber me-3">
                                <lord-icon src="https://cdn.lordicon.com/erxuunyq.json" trigger="hover" colors="primary:#4ba600" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Outstanding Balance</div>
                        </div>
                        <div class="h1 mb-0" style="color:#EF9F27;font-size:1.4rem;">
                            TZS {{ number_format($totalOutstanding, 2) }}
                        </div>
                        <div class="text-muted small mt-1">remaining to repay</div>
                    </div>
                </div>
            </div>

            {{-- Active Loans --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap green me-3">
                                <lord-icon src="https://cdn.lordicon.com/lbeordmv.json" trigger="hover" state="morph-pie-chart" colors="primary:#3B6D11" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Active Loans</div>
                        </div>
                        <div class="h1 mb-0" style="color:#639922;">
                            {{ $loans->getCollection()->where('status', 'disbursed')->count() }}
                        </div>
                        <div class="text-muted small mt-1">currently disbursed</div>
                    </div>
                </div>
            </div>

            {{-- Pending Approval --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap red me-3">
                                <lord-icon src="https://cdn.lordicon.com/ucjqqgja.json" trigger="hover" colors="primary:#A32D2D" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Pending Approval</div>
                        </div>
                        <div class="h1 mb-0" style="color:#E24B4A;">
                            {{ $loans->getCollection()->where('status', 'pending')->count() }}
                        </div>
                        <div class="text-muted small mt-1">awaiting review</div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ============================================================ --}}
        {{-- LOANS TABLE --}}
        {{-- ============================================================ --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <lord-icon src="https://cdn.lordicon.com/hnzvpwtz.json" trigger="hover" state="morph-card" colors="primary:#4ba600" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                    My Loan Applications
                </h3>
            </div>

            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Loan Type</th>
                            <th>Amount</th>
                            <th>Interest</th>
                            <th>Period</th>
                            <th>Monthly</th>
                            <th>Remaining</th>
                            <th>Status</th>
                            <th>Applied On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loans as $loan)
                            @php
                                $repaidPct = $loan->amount > 0
                                    ? max(0, min(100, round((($loan->amount - $loan->remaining_balance) / $loan->amount) * 100)))
                                    : 0;
                            @endphp
                            <tr>
                                <td class="fw-medium">{{ $loan->loanType->name ?? 'N/A' }}</td>
                                <td>
                                    <span class="loan-amount-pill">
                                        TZS {{ number_format($loan->amount, 2) }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $loan->interest_rate }}%</td>
                                <td class="text-muted">{{ $loan->repayment_period }} <span class="small">mo</span></td>
                                <td class="fw-medium">TZS {{ number_format($loan->monthly_installment, 2) }}</td>
                                <td>
                                    <div class="small fw-medium">TZS {{ number_format($loan->remaining_balance, 2) }}</div>
                                    <div class="repayment-bar" style="width:90px;">
                                        <div class="repayment-bar-fill" style="width:{{ $repaidPct }}%;"></div>
                                    </div>
                                    <div class="text-muted" style="font-size:10px;margin-top:2px;">{{ $repaidPct }}% repaid</div>
                                </td>
                                <td>
                                    @if($loan->status == 'pending')
                                        <span class="badge-pending">Pending</span>
                                    @elseif($loan->status == 'approved')
                                        <span class="badge-approved">Approved</span>
                                    @elseif($loan->status == 'disbursed')
                                        <span class="badge-active">Active</span>
                                    @elseif($loan->status == 'completed')
                                        <span class="badge-completed">Completed</span>
                                    @else
                                        <span class="badge-rejected">{{ ucfirst($loan->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $loan->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="text-center py-5">
                                        <lord-icon src="https://cdn.lordicon.com/hnzvpwtz.json" trigger="hover" state="morph-card" colors="primary:#d1d5db" style="width:48px;height:48px;"></lord-icon>
                                        <p class="text-muted mt-3 mb-0">No loan applications found</p>
                                        <p class="text-muted small">Contact HR to apply for a loan</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($loans->hasPages())
                <div class="card-footer d-flex align-items-center">
                    <p class="m-0 text-muted small">
                        Showing <strong>{{ $loans->firstItem() }}</strong> to <strong>{{ $loans->lastItem() }}</strong>
                        of <strong>{{ $loans->total() }}</strong> applications
                    </p>
                    <div class="ms-auto">
                        {{ $loans->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </div>

    </div>{{-- /.container-xl --}}
</div>{{-- /.page-body --}}

@endsection
