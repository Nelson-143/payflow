{{-- resources/views/salary-advances/create.blade.php --}}
@extends('layouts.tabler')
@section('title', 'New Salary Advance')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">{{ __('New Salary Advance') }}</h2>
                <div class="text-muted mt-1">{{ __('Request an advance on upcoming salary') }}</div>
            </div>
        </div>
        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="alert alert-info">
                    <div class="d-flex">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 8v4l3 3" />
                            </svg>
                        </div>
                        <div class="ms-2">
                            <strong>Salary Advance Terms:</strong><br>
                            • Maximum advance: 50% of monthly basic salary<br>
                            • Advance is deducted from next payroll<br>
                            • One active advance allowed per employee<br>
                            • No interest charged
                        </div>
                    </div>
                </div>

                <form action="{{ route('salary-advances.store') }}" method="POST" id="advanceForm">
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Advance Details</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label required">Employee</label>
                                <select class="form-select" name="employee_id" id="employee_id" required>
                                    <option value="">Select Employee</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}"
                                                data-salary="{{ $employee->basic_salary }}"
                                                data-code="{{ $employee->employee_code }}">
                                            {{ $employee->full_name }} ({{ $employee->employee_code }}) - Basic: {{ number_format($employee->basic_salary, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Advance Amount</label>
                                <div class="input-group">
                                    <span class="input-group-text">TZS</span>
                                    <input type="number" class="form-control" name="amount" id="amount" step="1000" required>
                                </div>
                                <small class="form-hint" id="amountHint"></small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Reason for Advance</label>
                                <textarea class="form-control" name="reason" rows="3" required placeholder="Please provide reason for advance..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="pending">Pending Approval</option>
                                    <option value="approved">Approved</option>
                                    <option value="disbursed">Approved & Disbursed</option>
                                </select>
                                <small class="form-hint">If disbursed, amount will be deducted from next payroll</small>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <a href="{{ route('salary-advances.index') }}" class="btn btn-outline-warning me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">Submit Request</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('page-scripts')
<script>
    const employeeSelect = document.getElementById('employee_id');
    const amountInput = document.getElementById('amount');
    const amountHint = document.getElementById('amountHint');
    let maxAmount = 0;

    function updateMaxAmount() {
        const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
        if (selectedOption && selectedOption.value) {
            const salary = parseFloat(selectedOption.dataset.salary) || 0;
            maxAmount = salary * 0.5; // 50% of basic salary
            amountHint.innerHTML = `Maximum advance: ${formatMoney(maxAmount)} (50% of basic salary)`;
            amountInput.max = maxAmount;

            if (parseFloat(amountInput.value) > maxAmount) {
                amountInput.value = maxAmount;
            }
        } else {
            amountHint.innerHTML = '';
            maxAmount = 0;
        }
    }

    function formatMoney(value) {
        return new Intl.NumberFormat('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(value);
    }

    employeeSelect.addEventListener('change', updateMaxAmount);

    document.getElementById('advanceForm').addEventListener('submit', function(e) {
        const amount = parseFloat(amountInput.value) || 0;
        const employee = employeeSelect.value;

        if (!employee) {
            e.preventDefault();
            alert('Please select an employee');
            return false;
        }

        if (amount < 1000) {
            e.preventDefault();
            alert('Advance amount must be at least TZS 1,000');
            return false;
        }

        if (maxAmount > 0 && amount > maxAmount) {
            e.preventDefault();
            alert(`Advance amount cannot exceed ${formatMoney(maxAmount)} (50% of basic salary)`);
            return false;
        }

        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';
    });

    updateMaxAmount();
</script>
@endpush
