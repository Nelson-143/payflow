@extends('layouts.tabler')

@section('title', 'Payslip - ' . $payslip->payslip_number)

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card d-print-none mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="card-title mb-0">Payslip Preview</h3>
                                <div class="text-muted small">
                                    {{ $payslip->payrollRun->payroll_month->format('F Y') }} &middot; {{ $payslip->employee->full_name }}
                                </div>
                            </div>
                            <div class="btn-list">
                                <button class="btn btn-primary" onclick="window.print()">Print</button>
                                <a href="{{ route('payslip-manager.index') }}" class="btn btn-outline-secondary">Back</a>
                            </div>
                        </div>
                    </div>
                </div>

                @include('payslip-manager.preview', ['payslip' => $payslip])
            </div>
        </div>
    </div>
</div>
@endsection
