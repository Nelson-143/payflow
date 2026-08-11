{{-- resources/views/contributions/create.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Create Contribution')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">{{ __('Create Contribution') }}</h2>
                <div class="text-muted mt-1">{{ __('Configure a new employer contribution rule') }}</div>
            </div>
        </div>
        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <form action="{{ route('contributions.store') }}" method="POST" id="contributionForm">
                    @csrf

                    {{-- Basic Information Card --}}
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Basic Information</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Contribution Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           name="name" value="{{ old('name') }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <small class="form-hint">e.g., NSSF Employer Share, SDL, WCF, NHIF Employer</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Contribution Code</label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror"
                                           name="code" value="{{ old('code') }}">
                                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <small class="form-hint">Unique code (e.g., NSSF_EMP, SDL, WCF)</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Category</label>
                                    <select class="form-select @error('category') is-invalid @enderror" name="category" required>
                                        <option value="">Select Category</option>
                                        <option value="statutory" {{ old('category') == 'statutory' ? 'selected' : '' }}>Statutory (Government Mandated)</option>
                                        <option value="pension" {{ old('category') == 'pension' ? 'selected' : '' }}>Pension Fund</option>
                                        <option value="health" {{ old('category') == 'health' ? 'selected' : '' }}>Health Fund (NHIF, Private)</option>
                                        <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <small class="form-hint">How this contribution is classified</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Priority Order</label>
                                    <input type="number" class="form-control @error('priority_order') is-invalid @enderror"
                                           name="priority_order" value="{{ old('priority_order', 100) }}" required>
                                    @error('priority_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <small class="form-hint">Lower numbers are calculated first</small>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          name="description" rows="2">{{ old('description') }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="form-hint">Optional description of this contribution</small>
                            </div>
                        </div>
                    </div>

                    {{-- Hidden inputs for calculation config --}}
                    <input type="hidden" name="calculation_type" id="calculation_type">
                    <input type="hidden" name="calculation_base" id="calculation_base">
                    <input type="hidden" name="percentage_value" id="percentage_value">
                    <input type="hidden" name="fixed_value" id="fixed_value">
                    <input type="hidden" name="has_cap" id="has_cap_hidden" value="0">
                    <input type="hidden" name="cap_amount" id="cap_amount_hidden">

                    {{-- Calculation Configuration Card --}}
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Calculation Configuration</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label required">Calculation Type</label>
                                    <select class="form-select" id="calc_type" required>
                                        <option value="">Select Type</option>
                                        <option value="percentage">Percentage of Base</option>
                                        <option value="fixed">Fixed Amount</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label required" id="base_label">Calculation Base</label>
                                    <select class="form-select" id="calc_base">
                                        <option value="gross_salary">Gross Salary</option>
                                        <option value="basic_salary">Basic Salary</option>
                                        <option value="allowances_total">Total Allowances</option>
                                        <option value="wage_bill">Total Wage Bill</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3" id="percentage_value_div" style="display: none;">
                                    <label class="form-label required">Percentage (%)</label>
                                    <input type="number" class="form-control" id="percentage_value_input" step="0.1" min="0" max="100">
                                </div>
                                <div class="col-md-4 mb-3" id="fixed_value_div" style="display: none;">
                                    <label class="form-label required">Fixed Amount (TZS)</label>
                                    <input type="number" class="form-control" id="fixed_value_input" step="1000">
</div>
                                 <div class="col-md-4 mb-3" id="cap_div" style="display: none;">
                                     <div class="form-check form-switch">
                                         <input class="form-check-input" type="checkbox" id="has_cap_checkbox">
                                         <label class="form-check-label" for="has_cap_checkbox">Apply Cap (Maximum Limit)</label>
                                     </div>
                                     <input type="number" class="form-control mt-2" id="cap_amount_input" placeholder="Maximum Amount" style="display: none;" step="1000">
                                 </div>
                                 <div class="row">
                                 <div class="col-md-6 mb-3">
                                     <label class="form-label required">Effective From</label>
                                     <input type="date" class="form-control @error('effective_from') is-invalid @enderror"
                                            name="effective_from" value="{{ old('effective_from', now()->format('Y-m-d')) }}" required>
                                     @error('effective_from')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                 </div>
                                 <div class="col-md-6 mb-3">
                                     <label class="form-label">Effective To</label>
                                     <input type="date" class="form-control @error('effective_to') is-invalid @enderror" name="effective_to">
                                     @error('effective_to')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                     <small class="form-hint">Leave empty for ongoing</small>
                                 </div>
                             </div>
                             </div>
                         </div>
                     </div>



                     {{-- Information Card --}}
                     <div class="card mb-3">
                         <div class="card-header">
                             <h3 class="card-title">Information</h3>
                         </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <strong>Important Note:</strong> Contributions are paid by the employer on top of the employee's salary.
                                They do not reduce the employee's net pay but increase the employer's total payroll cost.
                            </div>

                            <div class="alert alert-warning">
                                <strong>Common Tanzania Contributions:</strong><br>
                                <ul class="mb-0 mt-2">
                                    <li><strong>NSSF Employer Share:</strong> 10% of Basic Salary (with cap)</li>
                                    <li><strong>SDL (Skills Development Levy):</strong> 3.5% of Gross Salary (Mainland) or 4% (Zanzibar)</li>
                                    <li><strong>WCF (Workers Compensation Fund):</strong> 0.5% of Wage Bill</li>
                                    <li><strong>NHIF Employer:</strong> 3% of Basic Salary</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-footer text-end">
                            <a href="{{ route('contributions.index') }}" class="btn btn-outline-warning me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">Create Contribution</button>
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
    const calcType = document.getElementById('calc_type');
    const calcBase = document.getElementById('calc_base');
    const percentageDiv = document.getElementById('percentage_value_div');
    const fixedDiv = document.getElementById('fixed_value_div');
    const capDiv = document.getElementById('cap_div');
    const hasCapCheckbox = document.getElementById('has_cap_checkbox');
    const capAmountInput = document.getElementById('cap_amount_input');

    // Hidden inputs
    const calculationType = document.getElementById('calculation_type');
    const calculationBase = document.getElementById('calculation_base');
    const percentageValue = document.getElementById('percentage_value');
    const fixedValue = document.getElementById('fixed_value');
    const hasCapHidden = document.getElementById('has_cap_hidden');
    const capAmountHidden = document.getElementById('cap_amount_hidden');

    calcType.addEventListener('change', function() {
        percentageDiv.style.display = 'none';
        fixedDiv.style.display = 'none';
        capDiv.style.display = 'none';

        if (this.value === 'percentage') {
            percentageDiv.style.display = 'block';
            capDiv.style.display = 'block';
            calculationType.value = 'percentage';
        } else if (this.value === 'fixed') {
            fixedDiv.style.display = 'block';
            calculationType.value = 'fixed';
        } else {
            calculationType.value = '';
        }
    });

    hasCapCheckbox.addEventListener('change', function() {
        capAmountInput.style.display = this.checked ? 'block' : 'none';
        hasCapHidden.value = this.checked ? '1' : '0';
    });

    // Form submission
    document.getElementById('contributionForm').addEventListener('submit', function(e) {
        calculationBase.value = calcBase.value;

        if (calcType.value === 'percentage') {
            percentageValue.value = document.getElementById('percentage_value_input').value;
        } else if (calcType.value === 'fixed') {
            fixedValue.value = document.getElementById('fixed_value_input').value;
        }

        if (hasCapCheckbox.checked) {
            capAmountHidden.value = capAmountInput.value;
        }

        // Validation
        if (!calcType.value) {
            e.preventDefault();
            alert('Please select calculation type');
            return false;
        }

        if (calcType.value === 'percentage' && !percentageValue.value) {
            e.preventDefault();
            alert('Please enter percentage value');
            return false;
        }

        if (calcType.value === 'fixed' && !fixedValue.value) {
            e.preventDefault();
            alert('Please enter fixed amount');
            return false;
        }
    });
</script>
@endpush
