{{-- resources/views/payslip-templates/preview.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Preview Template — ' . $template->name)

@section('content')

@php
    // ── Build a realistic $payslip object from live account data ──────────────

    $sampleEmployee = \App\Models\Employee::where('account_id', auth()->user()->account_id)
        ->where('employment_status', 'active')
        ->with(['branch', 'department', 'position', 'bankDetails'])
        ->first();

    $noEmployee = !$sampleEmployee;
@endphp

{{-- Page header --}}
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    <i class="ti ti-eye me-2 text-muted"></i>
                    Preview: {{ $template->name }}
                </h2>
                <div class="text-muted mt-1">
                    Sample preview using live data from your account
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                @if(!$noEmployee)
                <button class="btn btn-outline-secondary" onclick="window.print()">
                    <i class="ti ti-printer me-1"></i> Print preview
                </button>
                @endif
                <a href="{{ route('payslip-templates.edit', $template->uuid) }}" class="btn btn-primary ms-2">
                    <i class="ti ti-edit me-1"></i> Edit template
                </a>
                <a href="{{ route('payslip-templates.index') }}" class="btn btn-outline-secondary ms-2">
                    <i class="ti ti-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        @include('partials._breadcrumbs', ['model' => $template])
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        @if($noEmployee)
            {{-- ── No employee found ── --}}
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center py-5">
                    <div class="mb-3">
                        <i class="ti ti-users-off" style="font-size:3rem; color:#c8cdd6;"></i>
                    </div>
                    <h3 class="text-muted">No active employees found</h3>
                    <p class="text-muted mt-2">
                        Add at least one active employee to your account to see a live preview of this template.
                    </p>
                    <a href="{{ route('employees.create') }}" class="btn btn-primary mt-3">
                        <i class="ti ti-plus me-1"></i> Add employee
                    </a>
                </div>
            </div>
        @else
        @php
            // ── Salary structures ──────────────────────────────────────────────
            $salaryStructures = $sampleEmployee->salaryStructures()
                ->where('is_active', true)
                ->with('salaryComponent')
                ->get();

            $basicSalary    = 0;
            $allowanceRows  = [];
            $grossSalary    = 0;

            foreach ($salaryStructures as $structure) {
                $amount    = (float) $structure->amount;
                $component = $structure->salaryComponent;

                if ($component->component_type === 'basic') {
                    $basicSalary  = $amount;
                    $grossSalary += $amount;
                } elseif ($component->component_type === 'allowance') {
                    $allowanceRows[$component->name] = $amount;
                    $grossSalary += $amount;
                }
            }

            // ── Deductions ────────────────────────────────────────────────────
            $deductions       = \App\Models\Deduction::where('account_id', auth()->user()->account_id)
                                    ->where('is_active', true)->get();
            $deductionBreakdown = [];
            $totalDeductions    = 0;

            foreach ($deductions as $deduction) {
                $config = $deduction->calculation_config;
                $amount = $config['type'] === 'percentage'
                    ? min($grossSalary * ($config['value'] / 100), $config['cap'] ?? PHP_INT_MAX)
                    : (float) ($config['value'] ?? 0);

                if ($amount > 0) {
                    $deductionBreakdown[] = [
                        'name'   => $deduction->name,
                        'code'   => $deduction->code,
                        'amount' => $amount,
                    ];
                    $totalDeductions += $amount;
                }
            }

            $netPay = $grossSalary - $totalDeductions;

            // ── Employer contributions ────────────────────────────────────────
            $contributions         = \App\Models\Contribution::where('account_id', auth()->user()->account_id)
                                         ->where('is_active', true)->get();
            $employerContributions = [];
            $totalEmployerCost     = $grossSalary;

            foreach ($contributions as $contribution) {
                $config = $contribution->calculation_config;
                $amount = $config['type'] === 'percentage'
                    ? min($grossSalary * ($config['value'] / 100), $config['cap'] ?? PHP_INT_MAX)
                    : (float) ($config['value'] ?? 0);

                if ($amount > 0) {
                    $employerContributions[] = [
                        'name'   => $contribution->name,
                        'code'   => $contribution->code,
                        'amount' => $amount,
                    ];
                    $totalEmployerCost += $amount;
                }
            }

            // ── Assemble $payslip ─────────────────────────────────────────────
            $samplePayroll                = new \stdClass();
            $samplePayroll->payment_date  = now();
            $samplePayroll->payroll_month = now();
            $samplePayroll->payslip_number = 'SAMPLE-' . date('Ymd');

            $sampleEP                        = new \stdClass();
            $sampleEP->basic_salary          = $basicSalary;
            $sampleEP->allowance_breakdown   = array_map(
                fn($name, $amount) => ['name' => $name, 'amount' => $amount],
                array_keys($allowanceRows), array_values($allowanceRows)
            );
            $sampleEP->total_allowances      = array_sum($allowanceRows);
            $sampleEP->gross_salary          = $grossSalary;
            $sampleEP->total_deductions      = $totalDeductions;
            $sampleEP->net_pay               = $netPay;
            $sampleEP->deduction_breakdown   = $deductionBreakdown;
            $sampleEP->employer_contributions = $employerContributions;
            $sampleEP->total_employer_cost   = $totalEmployerCost;

            $payslip                  = new \stdClass();
            $payslip->employee        = $sampleEmployee;
            $payslip->payrollRun      = $samplePayroll;
            $payslip->employeePayroll = $sampleEP;
            $payslip->template        = $template;
            $payslip->payslip_number  = $samplePayroll->payslip_number;
            $payslip->created_at      = now();
        @endphp

        {{-- Sample data notice --}}
        <div class="alert alert-info d-print-none mb-3 d-flex align-items-center gap-2">
            <i class="ti ti-info-circle flex-shrink-0"></i>
            <div>
                Showing a sample payslip for <strong>{{ $sampleEmployee->full_name }}</strong>
                using your current deductions and salary structures.
                Actual payslips will reflect each employee's individual configuration.
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8" id="print-area">
                @include('payslip-manager.preview', ['payslip' => $payslip])
            </div>
        </div>

        @endif

    </div>
</div>

@endsection

@push('styles')
<style>
@media print {
    .page-header, .alert, .d-print-none { display: none !important; }
    .container-xl { max-width: 100% !important; padding: 0 !important; }
    .col-lg-9, .col-xl-8 { width: 100% !important; max-width: 100% !important; flex: 0 0 100% !important; }
}
</style>
@endpush
