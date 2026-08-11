{{-- resources/views/deductions/edit.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Edit Deduction')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">{{ __('Edit Deduction') }}: {{ $deduction->name }}</h2>
                <div class="text-muted mt-1">{{ __('Update deduction configuration') }}</div>
            </div>
        </div>
        @include('partials._breadcrumbs', ['model' => $deduction])
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <form action="{{ route('deductions.update', $deduction->uuid) }}" method="POST" id="deductionForm">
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
                                    <label class="form-label required">Deduction Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           name="name" value="{{ old('name', $deduction->name) }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Deduction Code</label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror"
                                           name="code" value="{{ old('code', $deduction->code) }}">
                                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Category</label>
                                    <select class="form-select @error('category') is-invalid @enderror" name="category" required>
                                        <option value="statutory" {{ old('category', $deduction->category) == 'statutory' ? 'selected' : '' }}>Statutory (Government Mandated)</option>
                                        <option value="voluntary" {{ old('category', $deduction->category) == 'voluntary' ? 'selected' : '' }}>Voluntary (Employee Choice)</option>
                                        <option value="loan" {{ old('category', $deduction->category) == 'loan' ? 'selected' : '' }}>Loan Repayment</option>
                                        <option value="advance" {{ old('category', $deduction->category) == 'advance' ? 'selected' : '' }}>Salary Advance</option>
                                        <option value="penalty" {{ old('category', $deduction->category) == 'penalty' ? 'selected' : '' }}>Penalty</option>
                                        <option value="other" {{ old('category', $deduction->category) == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Priority Order</label>
                                    <input type="number" class="form-control @error('priority_order') is-invalid @enderror"
                                           name="priority_order" value="{{ old('priority_order', $deduction->priority_order) }}" required>
                                    @error('priority_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          name="description" rows="2">{{ old('description', $deduction->description) }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    @php
                        $config = $deduction->calculation_config;
                        $calcType = $config['type'] ?? 'percentage';
                        $calcBase = $config['base'] ?? 'gross_salary';
                        $percentageVal = $calcType === 'percentage' ? ($config['value'] ?? '') : '';
                        $fixedVal = $calcType === 'fixed' ? ($config['value'] ?? '') : '';
                        $hasCap = isset($config['cap']);
                        $capVal = $config['cap'] ?? '';
                        $brackets = $config['brackets'] ?? [];
                    @endphp

                    {{-- Hidden inputs for calculation config --}}
                    <input type="hidden" name="calculation_type" id="calculation_type" value="{{ $calcType }}">
                    <input type="hidden" name="calculation_base" id="calculation_base" value="{{ $calcBase }}">
                    <input type="hidden" name="percentage_value" id="percentage_value" value="{{ $percentageVal }}">
                    <input type="hidden" name="fixed_value" id="fixed_value" value="{{ $fixedVal }}">
                    <input type="hidden" name="has_cap" id="has_cap_hidden" value="{{ $hasCap ? '1' : '0' }}">
                    <input type="hidden" name="cap_amount" id="cap_amount_hidden" value="{{ $capVal }}">
                    <input type="hidden" name="progressive_brackets" id="progressive_brackets" value="{{ json_encode($brackets) }}">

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
                                        <option value="progressive" {{ $calcType == 'progressive' ? 'selected' : '' }}>Progressive (Tax Brackets)</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label required" id="base_label">Calculation Base</label>
                                    <select class="form-select" id="calc_base" {{ $calcType == 'progressive' ? 'disabled' : '' }}>
                                        <option value="gross_salary" {{ $calcBase == 'gross_salary' ? 'selected' : '' }}>Gross Salary</option>
                                        <option value="basic_salary" {{ $calcBase == 'basic_salary' ? 'selected' : '' }}>Basic Salary</option>
                                        <option value="taxable_income" {{ $calcBase == 'taxable_income' ? 'selected' : '' }}>Taxable Income</option>
                                        <option value="allowances_total" {{ $calcBase == 'allowances_total' ? 'selected' : '' }}>Total Allowances</option>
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

                            <div id="progressive_brackets_div" style="display: {{ $calcType == 'progressive' ? 'block' : 'none' }};">
                                <hr>
                                <label class="form-label">Progressive Tax Brackets</label>
                                <div id="brackets_container">
                                    <div class="row mb-2 bracket-row">
                                        <div class="col-md-4">From (TZS)</div>
                                        <div class="col-md-4">To (TZS)</div>
                                        <div class="col-md-3">Rate (%)</div>
                                        <div class="col-md-1"></div>
                                    </div>
                                    @forelse($brackets as $index => $bracket)
                                    <div class="row mb-2 bracket-row">
                                        <div class="col-md-4"><input type="number" class="form-control bracket-min" value="{{ $bracket['min'] ?? 0 }}" placeholder="Min"></div>
                                        <div class="col-md-4"><input type="number" class="form-control bracket-max" value="{{ $bracket['max'] ?? '' }}" placeholder="Max"></div>
                                        <div class="col-md-3"><input type="number" class="form-control bracket-rate" value="{{ $bracket['rate'] ?? 0 }}" placeholder="Rate %" step="0.1"></div>
                                        <div class="col-md-1"><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.bracket-row').remove()">×</button></div>
                                    </div>
                                    @empty
                                    <div class="row mb-2 bracket-row">
                                        <div class="col-md-4"><input type="number" class="form-control bracket-min" value="0" placeholder="Min"></div>
                                        <div class="col-md-4"><input type="number" class="form-control bracket-max" value="270000" placeholder="Max"></div>
                                        <div class="col-md-3"><input type="number" class="form-control bracket-rate" value="0" placeholder="Rate %" step="0.1"></div>
                                        <div class="col-md-1"></div>
                                    </div>
                                    @endforelse
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addBracket()">+ Add Bracket</button>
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
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="reduces_taxable_income" id="reduces_taxable_income" value="1" {{ $deduction->reduces_taxable_income ? 'checked' : '' }}>
                                        <label class="form-check-label" for="reduces_taxable_income">Reduces Taxable Income</label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Effective From</label>
                                    <input type="date" class="form-control @error('effective_from') is-invalid @enderror"
                                           name="effective_from" value="{{ old('effective_from', $deduction->effective_from->format('Y-m-d')) }}" required>
                                    @error('effective_from')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Effective To</label>
                                    <input type="date" class="form-control @error('effective_to') is-invalid @enderror"
                                           name="effective_to" value="{{ old('effective_to', $deduction->effective_to?->format('Y-m-d')) }}">
                                    @error('effective_to')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $deduction->is_active ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">Active</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Dependencies (Calculate After)</label>
                                <select class="form-select" name="depends_on[]" multiple>
                                    <option value="">None</option>
                                    <option value="gross_salary" {{ in_array('gross_salary', (array)$deduction->depends_on) ? 'selected' : '' }}>Gross Salary</option>
                                    <option value="basic_salary" {{ in_array('basic_salary', (array)$deduction->depends_on) ? 'selected' : '' }}>Basic Salary</option>
                                    <option value="taxable_income" {{ in_array('taxable_income', (array)$deduction->depends_on) ? 'selected' : '' }}>Taxable Income</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Remittance Details (JSON)</label>
                                <textarea class="form-control" name="remittance_details" rows="2" placeholder='{"entity": "TRA", "account": "12345", "reference": "tin_number"}'>{{ json_encode($deduction->remittance_details, JSON_PRETTY_PRINT) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-footer text-end">
                            <a href="{{ route('deductions.index') }}" class="btn btn-outline-warning me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">Update Deduction</button>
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
    const progressiveDiv = document.getElementById('progressive_brackets_div');
    const hasCapCheckbox = document.getElementById('has_cap_checkbox');
    const capAmountInput = document.getElementById('cap_amount_input');

    // Hidden inputs
    const calculationType = document.getElementById('calculation_type');
    const calculationBase = document.getElementById('calculation_base');
    const percentageValue = document.getElementById('percentage_value');
    const fixedValue = document.getElementById('fixed_value');
    const hasCapHidden = document.getElementById('has_cap_hidden');
    const capAmountHidden = document.getElementById('cap_amount_hidden');
    const progressiveBrackets = document.getElementById('progressive_brackets');

    calcType.addEventListener('change', function() {
        percentageDiv.style.display = 'none';
        fixedDiv.style.display = 'none';
        capDiv.style.display = 'none';
        progressiveDiv.style.display = 'none';
        calcBase.disabled = false;

        if (this.value === 'percentage') {
            percentageDiv.style.display = 'block';
            capDiv.style.display = 'block';
            calculationType.value = 'percentage';
        } else if (this.value === 'fixed') {
            fixedDiv.style.display = 'block';
            calculationType.value = 'fixed';
        } else if (this.value === 'progressive') {
            progressiveDiv.style.display = 'block';
            calcBase.value = 'taxable_income';
            calcBase.disabled = true;
            calculationType.value = 'progressive';
        }
    });

    hasCapCheckbox.addEventListener('change', function() {
        capAmountInput.style.display = this.checked ? 'block' : 'none';
        hasCapHidden.value = this.checked ? '1' : '0';
    });

    function collectBrackets() {
        const brackets = [];
        const rows = document.querySelectorAll('.bracket-row');

        rows.forEach((row, index) => {
            if (index === 0) return;

            const minInput = row.querySelector('.bracket-min');
            const maxInput = row.querySelector('.bracket-max');
            const rateInput = row.querySelector('.bracket-rate');

            if (minInput && minInput.value && maxInput && maxInput.value && rateInput && rateInput.value) {
                brackets.push({
                    min: minInput.value,
                    max: maxInput.value,
                    rate: rateInput.value
                });
            }
        });

        progressiveBrackets.value = JSON.stringify(brackets);
    }

    let bracketIndex = {{ count($brackets) + 1 }};
    function addBracket() {
        const container = document.getElementById('brackets_container');
        const newRow = document.createElement('div');
        newRow.className = 'row mb-2 bracket-row';
        newRow.innerHTML = `
            <div class="col-md-4"><input type="number" class="form-control bracket-min" placeholder="Min"></div>
            <div class="col-md-4"><input type="number" class="form-control bracket-max" placeholder="Max"></div>
            <div class="col-md-3"><input type="number" class="form-control bracket-rate" placeholder="Rate %" step="0.1"></div>
            <div class="col-md-1"><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.bracket-row').remove()">×</button></div>
        `;
        container.appendChild(newRow);
        bracketIndex++;
    }

    // Form submission
    document.getElementById('deductionForm').addEventListener('submit', function(e) {
        calculationBase.value = calcBase.value;

        if (calcType.value === 'percentage') {
            percentageValue.value = document.getElementById('percentage_value_input').value;
        } else if (calcType.value === 'fixed') {
            fixedValue.value = document.getElementById('fixed_value_input').value;
        }

        if (hasCapCheckbox.checked) {
            capAmountHidden.value = capAmountInput.value;
        }

        if (calcType.value === 'progressive') {
            collectBrackets();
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
