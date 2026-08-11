{{-- resources/views/portal/salary-breakdown.blade.php --}}
@extends('layouts.portal')
@section('title', 'Salary Breakdown')

@push('page-styles')
<style>
    .salary-hero {
       background: #0D1B2A; /* deep midnight blue */
    border-radius: var(--tblr-border-radius-lg, 8px);
    position: relative;
    overflow: hidden;
    }
    .salary-hero::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 200px; height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,0.07);
        pointer-events: none;
    }
    .salary-hero::after {
        content: '';
        position: absolute;
        bottom: -60px; right: 60px;
        width: 160px; height: 160px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
        pointer-events: none;
    }
    .stat-icon-wrap {
        width: 44px; height: 44px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .stat-icon-wrap.amber  { background: rgba(239,159,39,0.12); }
    .stat-icon-wrap.green  { background: rgba(99,153,34,0.12); }
    .stat-icon-wrap.red    { background: rgba(226,75,74,0.12); }
    .stat-icon-wrap.blue   { background: rgba(55,138,221,0.12); }

    .btn-orange {
        background: #EF9F27;
        color: #fff;
        border: none;
    }
    .btn-orange:hover {
        background: #4ba600;
        color: #fff;
    }
    .btn-outline-orange {
        color: #4ba600;
        border-color: #EF9F27;
        background: transparent;
    }
    .btn-outline-orange:hover {
        background: rgba(239,159,39,0.1);
        color: #4ba600;
        border-color: #4ba600;
    }
    .card { border: 0.5px solid var(--tblr-border-color, #e6e7e9); }
    .card-header { border-bottom: 0.5px solid var(--tblr-border-color, #e6e7e9); }

    .breakdown-table tr { border-bottom: 1px solid var(--tblr-border-color, #e6e7e9); }
    .breakdown-table tr:last-child { border-bottom: none; }
    .breakdown-table td { padding: 12px 0; vertical-align: middle; }
    .breakdown-table .label-cell { color: #5F5E5A; font-size: 14px; }
    .breakdown-table .value-cell { color: #1a1a1a; font-size: 14px; font-weight: 500; text-align: right; }

    .earnings-card .section-header { background: rgba(99,153,34,0.08); color: #3B6D11; }
    .deductions-card .section-header { background: rgba(226,75,74,0.08); color: #A32D2D; }
    .net-card .section-header { background: rgba(239,159,39,0.12); color: #854F0B; }

    .section-header {
        padding: 12px 20px;
        border-radius: var(--tblr-border-radius, 4px);
        font-weight: 600;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
    }
    .grand-total {
        background: rgba(239,159,39,0.08);
        border-radius: var(--tblr-border-radius, 4px);
        padding: 16px 20px;
        margin-top: 16px;
    }
    .net-highlight {
        background: linear-gradient(135deg, #EF9F27 0%, #4ba600 100%);
        color: #fff;
        border-radius: var(--tblr-border-radius-lg, 8px);
        padding: 24px;
        text-align: center;
    }
    .net-highlight .net-label {
        font-size: 13px;
        opacity: 0.85;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }
    .net-highlight .net-amount {
        font-size: 32px;
        font-weight: 700;
        line-height: 1;
    }
    .non-taxable-badge {
        background: rgba(55,138,221,0.12);
        color: #185FA5;
        font-size: 10px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 20px;
        margin-left: 8px;
    }
    .month-selector {
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.3);
        color: #fff;
        border-radius: 6px;
        padding: 6px 12px;
    }
    .month-selector:focus {
        background: rgba(255,255,255,0.25);
        color: #fff;
        border-color: rgba(255,255,255,0.5);
        outline: none;
    }
    .month-selector option {
        background: #fff;
        color: #1a1a1a;
    }
</style>
@endpush

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Salary Breakdown</h2>
                <div class="text-muted mt-1">
                    <span>View your earnings, deductions, and net pay details</span>
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="{{ route('portal.payslips') }}" class="btn btn-outline-orange">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2"/>
                        <path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4"/>
                        <path d="M7 13m0 2a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2z"/>
                    </svg>
                    View Payslips
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        {{-- ============================================================ --}}
        {{-- SALARY HERO + MONTH SELECTOR --}}
        {{-- ============================================================ --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="salary-hero p-4">
                    <div class="row align-items-center">
                        <div class="col">
                            <h2 class="mb-1 text-white fw-bold">{{ $payrollDate->format('F Y') }}</h2>
                            <p class="mb-0" style="color:rgba(255,255,255,0.75); font-size:14px;">
                                Payroll Period Summary
                            </p>
                        </div>
                        <div class="col-auto">
                            <form method="GET" class="d-flex align-items-center gap-2">
                                <input type="month" name="payroll_date" class="month-selector form-control form-control-sm"
                                       value="{{ $payrollDate->format('Y-m') }}">
                                <button type="submit" class="btn btn-light btn-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/>
                                        <path d="M21 21l-6 -6"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(!empty($deductions))
        {{-- ============================================================ --}}
        {{-- STAT CARDS --}}
        {{-- ============================================================ --}}
        <div class="row row-cards mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap green me-3">
                                <lord-icon src="https://cdn.lordicon.com/kiqyrejq.json" trigger="hover" colors="primary:#3B6D11" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Gross Salary</div>
                        </div>
                        <div class="h1 mb-0" style="color:#639922;">{{ number_format($grossSalary, 2) }}</div>
                        <div class="text-muted small">Total earnings before deductions</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap red me-3">
                                <lord-icon src="https://cdn.lordicon.com/hnzvpwtz.json" trigger="hover" colors="primary:#A32D2D" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Total Deductions</div>
                        </div>
                        <div class="h1 mb-0" style="color:#E24B4A;">{{ number_format($deductions['total_deductions'] ?? 0, 2) }}</div>
                        <div class="text-muted small">Tax, NSSF, and loan repayments</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap blue me-3">
                                <lord-icon src="https://cdn.lordicon.com/kydcudfv.json" trigger="hover" colors="primary:#185FA5" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Taxable Income</div>
                        </div>
                        <div class="h1 mb-0" style="color:#378ADD;">
                            @php
                                $taxableAllowances = collect($allowances)->where('is_taxable', true)->sum('amount');
                                $taxableIncome = $basicSalary + $taxableAllowances;
                            @endphp
                            {{ number_format($taxableIncome, 2) }}
                        </div>
                        <div class="text-muted small">Subject to PAYE tax</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon-wrap amber me-3">
                                <lord-icon src="https://cdn.lordicon.com/xuoapdes.json" trigger="hover" colors="primary:#4ba600" style="width:24px;height:24px"></lord-icon>
                            </div>
                            <div class="subheader text-muted">Net Pay</div>
                        </div>
                        <div class="h1 mb-0" style="color:#EF9F27;">{{ number_format($netSalary, 2) }}</div>
                        <div class="text-muted small">Take home amount</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- EARNINGS + DEDUCTIONS BREAKDOWN --}}
        {{-- ============================================================ --}}
        <div class="row row-cards mb-4">
            {{-- Earnings --}}
            <div class="col-lg-6">
                <div class="card earnings-card h-100">
                    <div class="card-header">
                        <h3 class="card-title">
                            <lord-icon src="https://cdn.lordicon.com/kiqyrejq.json" trigger="hover" colors="primary:#3B6D11" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                            Earnings
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="section-header earnings-card">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/>
                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                            </svg>
                            Income Components
                        </div>
                        <table class="table breakdown-table mb-0">
                            <tr>
                                <td class="label-cell">Basic Salary</td>
                                <td class="value-cell">{{ number_format($basicSalary, 2) }}</td>
                            </tr>
                            @foreach($allowances as $allowance)
                            <tr>
                                <td class="label-cell">
                                    {{ $allowance['name'] }}
                                    @if(!$allowance['is_taxable'])
                                        <span class="non-taxable-badge">Non-taxable</span>
                                    @endif
                                </td>
                                <td class="value-cell">{{ number_format($allowance['amount'], 2) }}</td>
                            </tr>
                            @endforeach
                        </table>
                        <div class="grand-total d-flex justify-content-between align-items-center">
                            <span class="fw-bold" style="color:#3B6D11;">Gross Salary</span>
                            <span class="h3 mb-0 fw-bold" style="color:#3B6D11;">{{ number_format($grossSalary, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Deductions --}}
            <div class="col-lg-6">
                <div class="card deductions-card h-100">
                    <div class="card-header">
                        <h3 class="card-title">
                            <lord-icon src="https://cdn.lordicon.com/hnzvpwtz.json" trigger="hover" colors="primary:#A32D2D" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                            Deductions
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="section-header deductions-card">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M14 3v4a1 1 0 0 0 1 1h4"/>
                                <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/>
                                <path d="M9 15l2 2l4 -4"/>
                            </svg>
                            Deduction Components
                        </div>
                        <table class="table breakdown-table mb-0">
                            <tr>
                                <td class="label-cell">PAYE (Income Tax)</td>
                                <td class="value-cell">{{ number_format($deductions['paye'] ?? 0, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="label-cell">NSSF Contribution</td>
                                <td class="value-cell">{{ number_format($deductions['nssf'] ?? 0, 2) }}</td>
                            </tr>
                            @if(($deductions['loan'] ?? 0) > 0)
                            <tr>
                                <td class="label-cell">Loan Repayment</td>
                                <td class="value-cell">{{ number_format($deductions['loan'], 2) }}</td>
                            </tr>
                            @endif
                        </table>
                        <div class="grand-total d-flex justify-content-between align-items-center" style="background: rgba(226,75,74,0.08);">
                            <span class="fw-bold" style="color:#A32D2D;">Total Deductions</span>
                            <span class="h3 mb-0 fw-bold" style="color:#A32D2D;">{{ number_format($deductions['total_deductions'] ?? 0, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- NET PAY HIGHLIGHT --}}
        {{-- ============================================================ --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="net-highlight">
                    <div class="net-label">Net Pay (Take Home)</div>
                    <div class="net-amount">TZS {{ number_format($netSalary, 2) }}</div>
                    <div class="mt-2" style="opacity:0.75; font-size:13px;">
                        {{ $payrollDate->format('F Y') }} Payroll Period
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- INFO ALERT --}}
        {{-- ============================================================ --}}
        <div class="row">
            <div class="col-12">
                <div class="alert alert-info d-flex align-items-center" role="alert" style="background: rgba(55,138,221,0.08); border-color: rgba(55,138,221,0.15); color: #185FA5;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon me-3" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                        <path d="M12 9h.01"/>
                        <path d="M11 12h1v4h1"/>
                    </svg>
                    <div>
                        <strong>Note:</strong> This is a summary of your salary breakdown. For detailed payslip with full breakdown, please visit the <a href="{{ route('portal.payslips') }}" style="color: #185FA5; text-decoration: underline;">Payslips section</a>.
                    </div>
                </div>
            </div>
        </div>

        @else
        {{-- ============================================================ --}}
        {{-- NO DATA STATE --}}
        {{-- ============================================================ --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <lord-icon src="https://cdn.lordicon.com/xuoapdes.json" trigger="hover" colors="primary:#d1d5db" style="width:64px;height:64px;"></lord-icon>
                        <h3 class="mt-3 text-muted">No Payroll Data Available</h3>
                        <p class="text-muted mb-3">No payroll records found for {{ $payrollDate->format('F Y') }}.</p>
                        <form method="GET" class="d-inline-flex align-items-center gap-2">
                            <input type="month" name="payroll_date" class="form-control form-control-sm"
                                   value="{{ $payrollDate->format('Y-m') }}">
                            <button type="submit" class="btn btn-orange btn-sm">Check Period</button>
                        </form>
                        <p class="text-muted small mt-3">Please check with HR if you believe this is an error.</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>{{-- /.container-xl --}}
</div>{{-- /.page-body --}}
@endsection
