{{-- resources/views/payroll/payslip.blade.php --}}
@extends('layouts.tabler')

@section('title', 'Payslip - ' . $payrollRun->payroll_month->format('F Y'))

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Action Bar (Screen Only) -->
                <div class="card d-print-none mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="card-title mb-0">Payslip Preview</h3>
                                <div class="text-muted small">
                                    {{ $payrollRun->payroll_month->format('F Y') }} &middot; {{ $employeePayroll->employee->full_name }}
                                </div>
                            </div>
                            <div class="btn-list">
                                <button class="btn btn-primary" onclick="window.print()">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" />
                                        <path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" />
                                        <path d="M9 17v4h6v-4" />
                                    </svg>
                                    Print Payslip
                                </button>
                                <a href="{{ route('payroll.show', $payrollRun->uuid) }}" class="btn btn-outline-secondary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M9 14l-4 -4l4 -4" />
                                        <path d="M5 10h11a4 4 0 1 1 0 8h-1" />
                                    </svg>
                                    Back to Payroll
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payslip using the shared template -->
                @php
                    // Build the payslip object structure expected by the template
                    $payslip = new stdClass();
                    $payslip->employee = $employeePayroll->employee;
                    $payslip->payrollRun = $payrollRun;
                    $payslip->employeePayroll = $employeePayroll;
                    $payslip->payslip_number = 'PS-' . $payrollRun->id . '-' . $employeePayroll->employee->id;
                    $payslip->created_at = now();

                    // Create template settings from account/company info
                    $payslip->template = new stdClass();
                    $payslip->template->settings = [
                        'primary_color' => '#1a2744',
                        'company_name' => $employeePayroll->employee->account->name ?? config('app.name', 'Company Name'),
                        'company_address' => $employeePayroll->employee->account->address ?? '',
                        'company_logo' => null,
                        'currency' => 'TZS',
                        'show_employer_contributions' => false,
                        'show_bank_details' => true,
                        'show_days_worked' => false,
                        'show_amount_in_words' => false,
                    ];
                @endphp

                @include('payslip-manager.preview', ['payslip' => $payslip])
            </div>
        </div>
    </div>
</div>

<style media="print">
    .d-print-none {
        display: none !important;
    }

    .page-body {
        padding: 0;
    }

    .container-xl {
        max-width: 100%;
        padding: 0;
    }

    .col-lg-8 {
        width: 100%;
        max-width: 100%;
        margin: 0;
    }

    .ps-card {
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        margin: 0;
    }
</style>
@endsection
