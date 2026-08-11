<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $payrollRun->name }} Payslips</title>
    <style>
        body { margin: 0; background: #fff; }
        .payslip-page { page-break-after: always; }
        .payslip-page:last-child { page-break-after: auto; }
    </style>
</head>
<body>
    @foreach($payslips as $payslip)
        <div class="payslip-page">
            @include('payslip-manager.preview', ['payslip' => $payslip])
        </div>
    @endforeach
</body>
</html>
