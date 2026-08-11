{{-- resources/views/payslip-manager/preview.blade.php --}}
{{--
    Pure partial — included via @include() from both:
      - payslip-templates/preview.blade.php  (template preview with sample data)
      - payslips/show.blade.php              (real payslip view/print)

    Required: $payslip object with:
      ->employee           (with branch, department, position, bankDetails)
      ->payrollRun         (->payment_date, ->payroll_month, ->payslip_number)
      ->employeePayroll    (->basic_salary, ->gross_salary, ->total_deductions, ->net_pay,
                            ->deduction_breakdown[], ->employer_contributions[], ->total_employer_cost)
      ->template           (->settings: primary_color, company_name, company_address, company_logo,
                            currency, show_employer_contributions, show_bank_details,
                            show_days_worked, show_amount_in_words)
      ->payslip_number
      ->created_at
--}}
@if(!isset($payslip))
    <div style="padding: 2rem; background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; color: #991b1b;">
        <strong>Error:</strong> Payslip data is not available. Please ensure $payslip is passed to this view.
    </div>
    @php return; @endphp
@endif

@php
    $e   = $payslip->employee;
    $pr  = $payslip->payrollRun;
    $ep  = $payslip->employeePayroll;

    $cfg = is_array($payslip->template->settings ?? null)
             ? $payslip->template->settings
             : (json_decode(json_encode($payslip->template->settings ?? []), true) ?? []);

    // Use account data as fallback for company info
    $account = auth()->user()?->account ?? ($e->account ?? null);

    $primaryColor   = $cfg['primary_color']               ?? '#1a2744';
    $companyName    = $cfg['company_name']                 ?? ($account->name ?? config('app.name', 'Company Name'));
    $companyAddress = $cfg['company_address']              ?? ($account->address ?? '');
    $showEmployer   = $cfg['show_employer_contributions']  ?? true;
    $showBank       = $cfg['show_bank_details']            ?? true;
    $showDays       = $cfg['show_days_worked']             ?? true;
    $showWords      = $cfg['show_amount_in_words']         ?? true;
    $logoUrl        = $cfg['company_logo']                 ?? ($account->logo ? asset('storage/accounts/logos/' . $account->logo) : null);
    $currency       = $cfg['currency']                     ?? 'TZS';

    $fmt = fn($n) => number_format(abs((float) $n), 2);

    // Allowance rows — prefer pre-built breakdown on the payroll object,
    // fall back to querying the employee's active salary structures.
    $allowanceRows = [];
    if (!empty($ep->allowance_breakdown)) {
        foreach ($ep->allowance_breakdown as $row) {
            $allowanceRows[$row['name']] = $row['amount'];
        }
    } else {
        $salaryStructures = method_exists($e, 'activeSalaryStructures')
            ? $e->activeSalaryStructures()->with('salaryComponent')->get()
            : collect();
        foreach ($salaryStructures as $s) {
            $comp = $s->salaryComponent;
            if ($comp && $comp->component_type === 'allowance') {
                $allowanceRows[$comp->name] = $s->amount;
            }
        }
    }
@endphp

{{-- ══════════════════════════════════════════════════════════
     STYLES  (scoped to .ps-card so they don't leak)
══════════════════════════════════════════════════════════ --}}
<style>
.ps-card *, .ps-card *::before, .ps-card *::after { box-sizing: border-box; margin: 0; padding: 0; }
.ps-card {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 13px; line-height: 1.5; color: #1a1a1a;
    background: #fff; border: 1px solid #e2e5ec;
    border-radius: 10px; overflow: hidden; margin-bottom: 2rem;
}
/* Header */
.ps-header { color:#fff; padding:1.75rem 2rem; display:flex; justify-content:space-between; align-items:flex-start; gap:1rem; }
.ps-header-logo { display:flex; align-items:center; gap:10px; }
.ps-header-logo img { height:40px; width:auto; object-fit:contain; }
.ps-monogram { width:38px; height:38px; border-radius:8px; background:rgba(255,255,255,.18); display:flex; align-items:center; justify-content:center; font-size:18px; font-weight:600; flex-shrink:0; }
.ps-company-name { font-size:18px; font-weight:600; }
.ps-company-addr { font-size:11px; opacity:.6; margin-top:2px; }
.ps-slip-meta { text-align:right; flex-shrink:0; }
.ps-slip-label  { font-size:11px; text-transform:uppercase; letter-spacing:.6px; opacity:.65; }
.ps-slip-month  { font-size:22px; font-weight:600; margin-top:2px; }
.ps-slip-number { font-size:11px; opacity:.5; margin-top:4px; font-family:monospace; }
/* Employee meta */
.ps-meta { display:grid; grid-template-columns:1fr 1fr; padding:1.25rem 2rem; border-bottom:1px solid #edf0f5; gap:1rem; }
.ps-meta-label { font-size:10px; text-transform:uppercase; letter-spacing:.6px; color:#8a93a8; font-weight:600; margin-bottom:5px; }
.ps-meta-name  { font-size:15px; font-weight:600; color:#1a1a1a; }
.ps-meta-sub   { font-size:12px; color:#5c6478; margin-top:2px; }
.ps-meta-chips { display:flex; gap:6px; margin-top:8px; flex-wrap:wrap; }
.ps-meta-right { text-align:right; }
.ps-chip       { font-size:10px; font-weight:600; padding:2px 8px; border-radius:20px; }
.ps-chip-green { background:#dcfce7; color:#15803d; }
.ps-chip-blue  { background:#dbeafe; color:#1d4ed8; }
/* Body */
.ps-body { display:grid; grid-template-columns:1fr 1fr; padding:1.25rem 2rem; gap:2rem; }
.ps-section-title { font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.7px; color:#8a93a8; margin-bottom:10px; display:flex; align-items:center; gap:8px; }
.ps-section-title::after { content:''; flex:1; height:1px; background:#edf0f5; }
.ps-table { width:100%; border-collapse:collapse; }
.ps-table td { padding:5.5px 0; vertical-align:middle; }
.ps-table td:first-child { color:#5c6478; }
.ps-table td:last-child  { text-align:right; font-family:monospace; font-size:12.5px; }
.ps-table .ps-subtotal td { border-top:1px solid #edf0f5; padding-top:9px; font-weight:700; color:#1a1a1a; }
.ps-table .ps-deduction td:last-child { color:#dc2626; }
/* Net pay */
.ps-net-wrap { padding:0 2rem 1.25rem; }
.ps-net { background:#f5f7fb; border-radius:8px; padding:1.1rem 1.5rem; display:flex; justify-content:space-between; align-items:center; }
.ps-net-label    { font-size:11px; color:#8a93a8; text-transform:uppercase; letter-spacing:.5px; }
.ps-net-title    { font-size:15px; font-weight:700; margin-top:2px; }
.ps-net-words    { font-size:11px; color:#8a93a8; margin-top:3px; font-style:italic; max-width:360px; }
.ps-net-currency { font-size:12px; color:#8a93a8; text-align:right; }
.ps-net-amount   { font-size:28px; font-weight:700; font-family:monospace; text-align:right; white-space:nowrap; }
/* Bank */
.ps-bank-wrap { padding:0 2rem 1.25rem; }
.ps-bank { display:flex; gap:2rem; flex-wrap:wrap; border:1px solid #edf0f5; border-radius:8px; padding:.9rem 1.25rem; }
.ps-bk-label { font-size:10px; color:#8a93a8; text-transform:uppercase; letter-spacing:.5px; font-weight:600; margin-bottom:3px; }
.ps-bk-val   { font-size:13px; font-family:monospace; }
/* Employer */
.ps-employer-wrap { padding:0 2rem 1.25rem; }
.ps-employer { border:1px dashed #d1d9e8; border-radius:8px; padding:1rem 1.25rem; }
/* Footer */
.ps-footer { border-top:1px solid #edf0f5; padding:.9rem 2rem; display:flex; justify-content:space-between; align-items:center; font-size:11px; color:#8a93a8; }
.ps-footer-stamp { display:flex; align-items:center; gap:6px; }
.ps-footer-dot   { width:6px; height:6px; border-radius:50%; background:#22c55e; flex-shrink:0; }
/* Print */
@media print {
    .ps-card { border:none !important; border-radius:0 !important; box-shadow:none !important; }
    .ps-header, .ps-net { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
}
</style>

{{-- ══════════════════════════════════════════════════════════
     PAYSLIP CARD
══════════════════════════════════════════════════════════ --}}
<div class="ps-card">

    {{-- HEADER --}}
    <div class="ps-header" style="background-color: {{ $primaryColor }};">
        <div class="ps-header-logo">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $companyName }}">
            @else
                <div class="ps-monogram">{{ strtoupper(substr($companyName, 0, 1)) }}</div>
            @endif
            <div>
                <div class="ps-company-name">{{ $companyName }}</div>
                @if($companyAddress)
                    <div class="ps-company-addr">{{ $companyAddress }}</div>
                @endif
            </div>
        </div>
        <div class="ps-slip-meta">
            <div class="ps-slip-label">Pay Slip</div>
            <div class="ps-slip-month">{{ \Carbon\Carbon::parse($pr->payroll_month)->format('F Y') }}</div>
            <div class="ps-slip-number">No. {{ $payslip->payslip_number }}</div>
        </div>
    </div>

    {{-- EMPLOYEE META --}}
    <div class="ps-meta">
        <div>
            <div class="ps-meta-label">Employee</div>
            <div class="ps-meta-name">{{ $e->full_name }}</div>
            <div class="ps-meta-sub">{{ optional($e->position)->name }}</div>
            <div class="ps-meta-chips">
                <span class="ps-chip ps-chip-blue">
                    {{ $e->employee_id ?? 'EMP-' . str_pad($e->id, 5, '0', STR_PAD_LEFT) }}
                </span>
                @if($e->department)
                    <span class="ps-chip ps-chip-blue">{{ $e->department->name }}</span>
                @endif
                @if($e->branch)
                    <span class="ps-chip ps-chip-blue">{{ $e->branch->name }}</span>
                @endif
                <span class="ps-chip ps-chip-green">{{ ucfirst($e->employment_status) }}</span>
            </div>
        </div>
        <div class="ps-meta-right">
            <div class="ps-meta-label">Payment</div>
            <div class="ps-meta-name">{{ $currency }} &middot; Monthly</div>
            <div class="ps-meta-sub">
                Payment date: {{ \Carbon\Carbon::parse($pr->payment_date)->format('d M Y') }}
            </div>
            <div class="ps-meta-sub" style="margin-top:4px;">
                Period:
                {{ \Carbon\Carbon::parse($pr->period_start ?? $pr->payroll_month)->format('d M Y') }}
                &ndash;
                {{ \Carbon\Carbon::parse($pr->period_end ?? \Carbon\Carbon::parse($pr->payroll_month)->endOfMonth())->format('d M Y') }}
            </div>
        </div>
    </div>

    {{-- EARNINGS & DEDUCTIONS --}}
    <div class="ps-body">

        <div>
            <div class="ps-section-title">Earnings</div>
            <table class="ps-table">
                <tr>
                    <td>Basic salary</td>
                    <td>{{ $fmt($ep->basic_salary) }}</td>
                </tr>
                @foreach($allowanceRows as $name => $amount)
                <tr>
                    <td>{{ $name }}</td>
                    <td>{{ $fmt($amount) }}</td>
                </tr>
                @endforeach
                <tr class="ps-subtotal">
                    <td>Gross salary</td>
                    <td>{{ $fmt($ep->gross_salary) }}</td>
                </tr>
            </table>
        </div>

        <div>
            <div class="ps-section-title">Deductions</div>
            <table class="ps-table">
                @foreach($ep->deduction_breakdown as $d)
                <tr class="ps-deduction">
                    <td>{{ $d['name'] }}</td>
                    <td>&ndash; {{ $fmt($d['amount']) }}</td>
                </tr>
                @endforeach
                <tr class="ps-subtotal ps-deduction">
                    <td>Total deductions</td>
                    <td>&ndash; {{ $fmt($ep->total_deductions) }}</td>
                </tr>
            </table>

            @if($showDays && isset($ep->working_days))
            <div style="height:1.25rem;"></div>
            <div class="ps-section-title">Attendance</div>
            <table class="ps-table">
                <tr><td>Working days</td><td>{{ $ep->working_days ?? '—' }}</td></tr>
                <tr><td>Days present</td> <td>{{ $ep->days_present  ?? '—' }}</td></tr>
                <tr><td>Leave days</td>   <td>{{ $ep->leave_days    ?? '—' }}</td></tr>
            </table>
            @endif
        </div>

    </div>

    {{-- NET PAY --}}
    <div class="ps-net-wrap">
        <div class="ps-net">
            <div>
                <div class="ps-net-label">Net pay</div>
                <div class="ps-net-title">Take-home amount</div>
                @if($showWords && !empty($ep->net_pay_in_words))
                    <div class="ps-net-words">{{ $ep->net_pay_in_words }}</div>
                @endif
            </div>
            <div>
                <div class="ps-net-currency">{{ $currency }}</div>
                <div class="ps-net-amount">{{ $fmt($ep->net_pay) }}</div>
            </div>
        </div>
    </div>

    {{-- BANK DETAILS --}}
    @if($showBank && $e->bankDetails)
    @php
        $bankDetail = $e->bankDetails instanceof \Illuminate\Database\Eloquent\Collection
                      ? $e->bankDetails->first()
                      : $e->bankDetails;
    @endphp
    @if($bankDetail)
    <div class="ps-bank-wrap">
        <div class="ps-bank">
            <div>
                <div class="ps-bk-label">Bank</div>
                <div class="ps-bk-val">{{ $bankDetail->bank_name }}</div>
            </div>
            <div>
                <div class="ps-bk-label">Account name</div>
                <div class="ps-bk-val">{{ $bankDetail->account_name }}</div>
            </div>
            <div>
                <div class="ps-bk-label">Account number</div>
                <div class="ps-bk-val">{{ $bankDetail->account_number }}</div>
            </div>
            @if($bankDetail->branch_name)
            <div>
                <div class="ps-bk-label">Branch</div>
                <div class="ps-bk-val">{{ $bankDetail->branch_name }}</div>
            </div>
            @endif
        </div>
    </div>
    @endif
    @endif

    {{-- EMPLOYER CONTRIBUTIONS --}}
    @if($showEmployer && !empty($ep->employer_contributions))
    <div class="ps-employer-wrap">
        <div class="ps-employer">
            <div class="ps-section-title">Employer contributions (cost to company)</div>
            <table class="ps-table">
                @foreach($ep->employer_contributions as $c)
                <tr>
                    <td>{{ $c['name'] }}</td>
                    <td>{{ $fmt($c['amount']) }}</td>
                </tr>
                @endforeach
                <tr class="ps-subtotal">
                    <td>Total employer contributions</td>
                    <td>{{ $fmt(array_sum(array_column($ep->employer_contributions, 'amount'))) }}</td>
                </tr>
                <tr class="ps-subtotal">
                    <td>Total cost to company</td>
                    <td>{{ $fmt($ep->total_employer_cost) }}</td>
                </tr>
            </table>
        </div>
    </div>
    @endif

    {{-- FOOTER --}}
    <div class="ps-footer">
        <div class="ps-footer-stamp">
            <span class="ps-footer-dot"></span>
            <span>Payroll verified &amp; approved &mdash; HR Department</span>
        </div>
        <span>
            Computer-generated payslip &middot;
            {{ \Carbon\Carbon::parse($payslip->created_at)->format('d M Y H:i') }}
        </span>
    </div>

</div>{{-- /.ps-card --}}
