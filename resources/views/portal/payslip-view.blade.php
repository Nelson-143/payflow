{{-- resources/views/portal/payslip-view.blade.php --}}
@extends('layouts.portal')
@section('title', 'Payslip - ' . $payslip->payrollRun->payroll_month->format('F Y'))

@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">My Payslip</h2>
                    <div class="text-muted mt-1">
                        {{ $payslip->payrollRun->payroll_month->format('F Y') }}
                    </div>
                </div>

                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <a href="{{ route('portal.payslips') }}" class="btn btn-outline-orange me-2">Back</a>
                        <button class="btn btn-orange" onclick="window.print()">Print Payslip</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    @include('payslip-manager.preview', ['payslip' => $payslip])
                </div>
            </div>
        </div>
    </div>
@endsection

