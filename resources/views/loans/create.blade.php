{{-- resources/views/loans/create.blade.php --}}
@extends('layouts.tabler')
@section('title', 'New Loan Application')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('New Loan Application') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Create a new loan for an employee') }}
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <form action="{{ route('loans.store') }}" method="POST" id="loanForm">
                    @csrf

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Loan Details</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                {{-- Employee Selection --}}
                                <div class="col-md-12 mb-3">
                                    <label class="form-label required">{{ __('Employee') }}</label>
                                    <select class="form-select @error('employee_id') is-invalid @enderror"
                                            name="employee_id" id="employee_id" required>
                                        <option value="">{{ __('Select Employee') }}</option>
                                        @foreach($employees as $employee)
                                            <option value="{{ $employee->id }}"
                                                    data-salary="{{ $employee->basic_salary }}"
                                                    data-code="{{ $employee->employee_code }}"
                                                    {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                                {{ $employee->full_name }} ({{ $employee->employee_code }}) - Basic: {{ number_format($employee->basic_salary, 2) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('employee_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Loan Type --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('Loan Type') }}</label>
                                    <select class="form-select @error('loan_type_id') is-invalid @enderror"
                                            name="loan_type_id" id="loan_type_id" required>
                                        <option value="">{{ __('Select Loan Type') }}</option>
                                        @foreach($loanTypes as $type)
                                            <option value="{{ $type->id }}"
                                                    data-config='{{ json_encode($type->terms_config) }}'
                                                    {{ old('loan_type_id') == $type->id ? 'selected' : '' }}>
                                                {{ $type->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('loan_type_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-hint" id="loanTypeHint"></small>
                                </div>

                                {{-- Amount --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('Loan Amount') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TZS</span>
                                        <input type="number" class="form-control @error('amount') is-invalid @enderror"
                                               name="amount" id="amount" step="1000" min="1000"
                                               value="{{ old('amount') }}" placeholder="Enter amount" required>
                                    </div>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-hint" id="amountHint"></small>
                                </div>
                            </div>

                            <div class="row">
                                {{-- Interest Rate --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('Interest Rate (%)') }}</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control @error('interest_rate') is-invalid @enderror"
                                               name="interest_rate" id="interest_rate" step="0.5" min="0" max="100"
                                               value="{{ old('interest_rate', 0) }}" required>
                                        <span class="input-group-text">%</span>
                                    </div>
                                    @error('interest_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-hint" id="interestHint"></small>
                                </div>

                                {{-- Repayment Period --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('Repayment Period') }}</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control @error('repayment_period') is-invalid @enderror"
                                               name="repayment_period" id="repayment_period" min="1" max="60"
                                               value="{{ old('repayment_period', 12) }}" required>
                                        <span class="input-group-text">months</span>
                                    </div>
                                    @error('repayment_period')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-hint">Maximum 60 months (5 years)</small>
                                </div>
                            </div>

                            {{-- Loan Summary Card --}}
                            <div class="card bg-light mt-3">
                                <div class="card-body">
                                    <h4 class="card-title mb-3">{{ __('Loan Summary') }}</h4>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="text-muted small">Principal Amount</div>
                                            <div class="h3 mb-0" id="principalDisplay">0.00</div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="text-muted small">Total Interest</div>
                                            <div class="h3 mb-0" id="interestDisplay">0.00</div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="text-muted small">Total Repayable</div>
                                            <div class="h3 mb-0 text-primary" id="totalRepayableDisplay">0.00</div>
                                        </div>
                                    </div>
                                    <hr class="my-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="text-muted small">Monthly Installment</div>
                                            <div class="h2 mb-0 text-success" id="monthlyInstallmentDisplay">0.00</div>
                                            <div class="small text-muted">per month for <span id="periodText">0</span> months</div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="text-muted small">Deduction from</div>
                                            <div class="h2 mb-0" id="deductionBasisDisplay">Basic Salary</div>
                                            <div class="small text-muted" id="deductionRatio"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Purpose --}}
                            <div class="mb-3 mt-3">
                                <label class="form-label">{{ __('Purpose of Loan') }}</label>
                                <textarea class="form-control @error('purpose') is-invalid @enderror"
                                          name="purpose" rows="3"
                                          placeholder="Describe the purpose of this loan...">{{ old('purpose') }}</textarea>
                                @error('purpose')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="mb-3">
                                <label class="form-label">{{ __('Status') }}</label>
                                <select class="form-select @error('status') is-invalid @enderror" name="status">
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending Approval</option>
                                    <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved (Ready for Disbursement)</option>
                                    <option value="disbursed" {{ old('status') == 'disbursed' ? 'selected' : '' }}>Approved & Disbursed</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="alert alert-info">
                                <strong>Note:</strong> If you select "Approved & Disbursed", the loan will be activated and monthly deductions will start from the next payroll cycle.
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <a href="{{ route('loans.index') }}" class="btn btn-outline-warning me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">Submit Loan Application</button>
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
    let currentSalary = 0;
    let currentLoanTypeConfig = null;

    // Get DOM elements
    const employeeSelect = document.getElementById('employee_id');
    const loanTypeSelect = document.getElementById('loan_type_id');
    const amountInput = document.getElementById('amount');
    const interestRateInput = document.getElementById('interest_rate');
    const repaymentPeriodInput = document.getElementById('repayment_period');

    const principalDisplay = document.getElementById('principalDisplay');
    const interestDisplay = document.getElementById('interestDisplay');
    const totalRepayableDisplay = document.getElementById('totalRepayableDisplay');
    const monthlyInstallmentDisplay = document.getElementById('monthlyInstallmentDisplay');
    const periodText = document.getElementById('periodText');
    const deductionBasisDisplay = document.getElementById('deductionBasisDisplay');
    const deductionRatio = document.getElementById('deductionRatio');
    const amountHint = document.getElementById('amountHint');
    const loanTypeHint = document.getElementById('loanTypeHint');

    // Calculate loan summary
    function calculateLoanSummary() {
        const principal = parseFloat(amountInput.value) || 0;
        const interestRate = parseFloat(interestRateInput.value) || 0;
        const period = parseInt(repaymentPeriodInput.value) || 1;

        // Calculate interest and total repayable
        const interest = principal * (interestRate / 100);
        const totalRepayable = principal + interest;
        const monthlyInstallment = totalRepayable / period;

        // Update displays
        principalDisplay.textContent = formatMoney(principal);
        interestDisplay.textContent = formatMoney(interest);
        totalRepayableDisplay.textContent = formatMoney(totalRepayable);
        monthlyInstallmentDisplay.textContent = formatMoney(monthlyInstallment);
        periodText.textContent = period;

        // Calculate deduction ratio if employee selected
        if (currentSalary > 0 && monthlyInstallment > 0) {
            const ratio = (monthlyInstallment / currentSalary) * 100;
            deductionRatio.innerHTML = ratio.toFixed(1) + '% of salary';

            if (ratio > 50) {
                deductionRatio.classList.add('text-danger');
                deductionRatio.style.color = '#dc3545';
            } else if (ratio > 30) {
                deductionRatio.classList.add('text-warning');
                deductionRatio.style.color = '#ffc107';
            } else {
                deductionRatio.classList.remove('text-danger', 'text-warning');
                deductionRatio.style.color = '#198754';
            }
        }

        // Update max amount based on loan type
        updateMaxAmount();
    }

    // Update max amount based on loan type
    function updateMaxAmount() {
        if (currentLoanTypeConfig && currentSalary > 0) {
            const maxPercentage = currentLoanTypeConfig.max_amount_percentage_of_basic || 300;
            const maxAmount = currentSalary * (maxPercentage / 100);
            amountHint.innerHTML = `Maximum: ${formatMoney(maxAmount)} (${maxPercentage}% of basic salary)`;
            amountInput.max = maxAmount;

            if (parseFloat(amountInput.value) > maxAmount) {
                amountInput.value = maxAmount;
                calculateLoanSummary();
            }
        } else {
            amountHint.innerHTML = '';
        }
    }

    // Update employee info
    function updateEmployeeInfo() {
        const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
        if (selectedOption && selectedOption.value) {
            currentSalary = parseFloat(selectedOption.dataset.salary) || 0;
            updateMaxAmount();
            calculateLoanSummary();
        } else {
            currentSalary = 0;
        }
    }

    // Update loan type info
    function updateLoanTypeInfo() {
        const selectedOption = loanTypeSelect.options[loanTypeSelect.selectedIndex];
        if (selectedOption && selectedOption.value) {
            try {
                currentLoanTypeConfig = JSON.parse(selectedOption.dataset.config);
                loanTypeHint.innerHTML = currentLoanTypeConfig.description || '';

                // Set default interest rate if specified
                if (currentLoanTypeConfig.interest_rate_default) {
                    interestRateInput.value = currentLoanTypeConfig.interest_rate_default;
                }

                updateMaxAmount();
                calculateLoanSummary();
            } catch (e) {
                console.error('Error parsing loan type config');
            }
        } else {
            currentLoanTypeConfig = null;
            loanTypeHint.innerHTML = '';
        }
    }

    // Format money
    function formatMoney(value) {
        return new Intl.NumberFormat('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(value);
    }

    // Event listeners
    amountInput.addEventListener('input', calculateLoanSummary);
    interestRateInput.addEventListener('input', calculateLoanSummary);
    repaymentPeriodInput.addEventListener('input', calculateLoanSummary);
    employeeSelect.addEventListener('change', updateEmployeeInfo);
    loanTypeSelect.addEventListener('change', updateLoanTypeInfo);

    // Initial calculation
    calculateLoanSummary();

    // Form validation
    document.getElementById('loanForm').addEventListener('submit', function(e) {
        const amount = parseFloat(amountInput.value) || 0;
        const employee = employeeSelect.value;
        const loanType = loanTypeSelect.value;

        if (!employee) {
            e.preventDefault();
            alert('Please select an employee');
            return false;
        }

        if (!loanType) {
            e.preventDefault();
            alert('Please select a loan type');
            return false;
        }

        if (amount < 1000) {
            e.preventDefault();
            alert('Loan amount must be at least TZS 1,000');
            return false;
        }

        const maxAmount = amountInput.max;
        if (maxAmount && amount > maxAmount) {
            e.preventDefault();
            alert(`Loan amount cannot exceed ${formatMoney(maxAmount)}`);
            return false;
        }

        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';
    });
</script>
@endpush
