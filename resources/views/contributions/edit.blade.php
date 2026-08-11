{{-- resources/views/contributions/edit.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Edit Contribution')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">{{ __('Edit Contribution') }}: {{ $contribution->name }}</h2>
                <div class="text-muted mt-1">{{ __('Update contribution configuration') }}</div>
            </div>
        </div>
        @include('partials._breadcrumbs', ['model' => $contribution])
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <form action="{{ route('contributions.update', $contribution->uuid) }}" method="POST" id="contributionForm">
                    @csrf
                    @method('PUT')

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
                                           name="name" value="{{ old('name', $contribution->name) }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Contribution Code</label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror"
                                           name="code" value="{{ old('code', $contribution->code) }}">
                                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Category</label>
                                    <select class="form-select @error('category') is-invalid @enderror" name="category" required>
                                        <option value="statutory" {{ old('category', $contribution->category) == 'statutory' ? 'selected' : '' }}>Statutory (Government Mandated)</option>
                                        <option value="pension" {{ old('category', $contribution->category) == 'pension' ? 'selected' : '' }}>Pension Fund</option>
                                        <option value="health" {{ old('category', $contribution->category) == 'health' ? 'selected' : '' }}>Health Fund (NHIF, Private)</option>
                                        <option value="other" {{ old('category', $contribution->category) == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Priority Order</label>
                                    <input type="number" class="form-control @error('priority_order') is-invalid @enderror"
                                           name="priority_order" value="{{ old('priority_order', $contribution->priority_order) }}" required>
                                    @error('priority_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          name="description" rows="2">{{ old('description', $contribution->description) }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    @php
                        $config = $contribution->calculation_config;
                        $calcType = $config['type'] ?? 'percentage';
                        $calcBase = $config['base'] ?? 'gross_salary';
                        $percentageVal = $calcType === 'percentage' ? ($config['value'] ?? '') : '';
                        $fixedVal = $calcType === 'fixed' ? ($config['value'] ?? '') : '';
                        $hasCap = isset($config['cap']);
                        $capVal = $config['cap'] ?? '';
                    @endphp

                    {{-- Hidden inputs for calculation config --}}
                    <input type="hidden" name="calculation_type" id="calculation_type" value="{{ $calcType }}">
                    <input type="hidden" name="calculation_base" id="calculation_base" value="{{ $calcBase }}">
                    <input type="hidden" name="percentage_value" id="percentage_value" value="{{ $percentageVal }}">
                    <input type="hidden" name="fixed_value" id="fixed_value" value="{{ $fixedVal }}">
                    <input type="hidden" name="has_cap" id="has_cap_hidden" value="{{ $hasCap ? '1' : '0' }}">
                    <input type="hidden" name="cap_amount" id="cap_amount_hidden" value="{{ $capVal }}">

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
                                        <option value="percentage" {{ $calcType == 'percentage' ? 'selected' : '' }}>Percentage of Base</option>
                                        <option value="fixed" {{ $calcType == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label required" id="base_label">Calculation Base</label>
                                    <select class="form-select" id="calc_base">
                                        <option value="gross_salary" {{ $calcBase == 'gross_salary' ? 'selected' : '' }}>Gross Salary</option>
                                        <option value="basic_salary" {{ $calcBase == 'basic_salary' ? 'selected' : '' }}>Basic Salary</option>
                                        <option value="allowances_total" {{ $calcBase == 'allowances_total' ? 'selected' : '' }}>Total Allowances</option>
                                        <option value="wage_bill" {{ $calcBase == 'wage_bill' ? 'selected' : '' }}>Total Wage Bill</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3" id="percentage_value_div" style="display: {{ $calcType == 'percentage' ? 'block' : 'none' }};">
                                    <label class="form-label required">Percentage (%)</label>
                                    <input type="number" class="form-control" id="percentage_value_input"
                                           value="{{ $percentageVal }}" step="0.1" min="0" max="100">
                                </div>
                                <div class="col-md-4 mb-3" id="fixed_value_div" style="display: {{ $calcType == 'fixed' ? 'block' : 'none' }};">
                                    <label class="form-label required">Fixed Amount (TZS)</label>
                                    <input type="number" class="form-control" id="fixed_value_input"
                                           value="{{ $fixedVal }}" step="1000">
                                </div>
                                <div class="col-md-4 mb-3" id="cap_div" style="display: {{ $calcType == 'percentage' ? 'block' : 'none' }};">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="has_cap_checkbox" {{ $hasCap ? 'checked' : '' }}>
                                        <label class="form-check-label" for="has_cap_checkbox">Apply Cap (Maximum Limit)</label>
                                    </div>
                                    <input type="number" class="form-control mt-2" id="cap_amount_input"
                                           value="{{ $capVal }}" placeholder="Maximum Amount" style="display: {{ $hasCap ? 'block' : 'none' }};" step="1000">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Other Configuration Card --}}
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Other Configuration</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Effective From</label>
                                    <input type="date" class="form-control @error('effective_from') is-invalid @enderror"
                                           name="effective_from" value="{{ old('effective_from', $contribution->effective_from->format('Y-m-d')) }}" required>
                                    @error('effective_from')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Effective To</label>
                                    <input type="date" class="form-control @error('effective_to') is-invalid @enderror"
                                           name="effective_to" value="{{ old('effective_to', $contribution->effective_to?->format('Y-m-d')) }}">
                                    @error('effective_to')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $contribution->is_active ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">Active</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Dependencies (Calculate After)</label>
                                <select class="form-select" name="depends_on[]" multiple>
                                    <option value="">None</option>
                                    <option value="gross_salary" {{ in_array('gross_salary', (array)$contribution->depends_on) ? 'selected' : '' }}>Gross Salary</option>
                                    <option value="basic_salary" {{ in_array('basic_salary', (array)$contribution->depends_on) ? 'selected' : '' }}>Basic Salary</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Applicability Conditions (JSON)</label>
                                <textarea class="form-control" name="applicability" rows="2">{{ json_encode($contribution->applicability, JSON_PRETTY_PRINT) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Remittance Details (JSON)</label>
                                <textarea class="form-control" name="remittance_details" rows="2">{{ json_encode($contribution->remittance_details, JSON_PRETTY_PRINT) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-footer text-end">
                            <a href="{{ route('contributions.index') }}" class="btn btn-outline-warning me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">Update Contribution</button>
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

    function updateFields() {
        const selectedType = calcType.value;

        percentageDiv.style.display = 'none';
        fixedDiv.style.display = 'none';
        capDiv.style.display = 'none';

        if (selectedType === 'percentage') {
            percentageDiv.style.display = 'block';
            capDiv.style.display = 'block';
            calculationType.value = 'percentage';
        } else if (selectedType === 'fixed') {
            fixedDiv.style.display = 'block';
            calculationType.value = 'fixed';
        }
    }

    calcType.addEventListener('change', updateFields);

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

        if (calcType.value === 'percentage' && (!percentageValue.value || percentageValue.value === '')) {
            e.preventDefault();
            alert('Please enter percentage value');
            return false;
        }

        if (calcType.value === 'fixed' && (!fixedValue.value || fixedValue.value === '')) {
            e.preventDefault();
            alert('Please enter fixed amount');
            return false;
        }
    });

    // Initialize
    updateFields();
    if (hasCapCheckbox.checked) {
        capAmountInput.style.display = 'block';
    }
</script>
@endpush
