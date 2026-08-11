{{-- resources/views/salary-components/create.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Create Salary Component')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Create Salary Component') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Define the structure of your salary (Basic Salary, Allowances, etc.)') }}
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
                <form action="{{ route('salary-components.store') }}" method="POST">
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Component Configuration</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Component Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-hint">e.g., Basic Salary, House Allowance, Transport Allowance</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Component Code</label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror"
                                           name="code" value="{{ old('code') }}">
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-hint">Optional unique code (e.g., BASIC, HOUSE, TRANSPORT)</small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Component Type</label>
                                    <select class="form-select @error('component_type') is-invalid @enderror"
                                            name="component_type" id="component_type" required>
                                        <option value="basic" {{ old('component_type') == 'basic' ? 'selected' : '' }}
                                                {{ $hasBasic ? 'disabled' : '' }}>
                                            Basic Salary {{ $hasBasic ? '(Already exists)' : '' }}
                                        </option>
                                        <option value="allowance" {{ old('component_type') == 'allowance' ? 'selected' : '' }}>Allowance</option>
                                        <option value="deduction" {{ old('component_type') == 'deduction' ? 'selected' : '' }}>Deduction</option>
                                        <option value="other" {{ old('component_type') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('component_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-hint" id="typeHint">
                                        Basic Salary: Base salary (only one allowed)<br>
                                        Allowance: Adds to gross salary (e.g., House Allowance)<br>
                                        Deduction: Subtracts from salary (e.g., Loan Repayment)<br>
                                        Other: Other earnings
                                    </small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch mt-4">
                                        <input class="form-check-input" type="checkbox" name="is_taxable" id="is_taxable" value="1" checked>
                                        <label class="form-check-label" for="is_taxable">
                                            {{ __('Taxable') }}
                                        </label>
                                    </div>
                                    <small class="form-hint">Does this component contribute to taxable income?</small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_part_of_gross" id="is_part_of_gross" value="1" checked>
                                        <label class="form-check-label" for="is_part_of_gross">
                                            {{ __('Part of Gross Salary') }}
                                        </label>
                                    </div>
                                    <small class="form-hint">Does this component count toward gross salary?</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_mandatory" id="is_mandatory" value="1">
                                        <label class="form-check-label" for="is_mandatory">
                                            {{ __('Mandatory for All Employees') }}
                                        </label>
                                    </div>
                                    <small class="form-hint">If checked, this component will be automatically added to all employees</small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror"
                                           name="sort_order" value="{{ old('sort_order', 0) }}">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-hint">Lower numbers appear first</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch mt-4">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                                        <label class="form-check-label" for="is_active">
                                            {{ __('Active') }}
                                        </label>
                                    </div>
                                    <small class="form-hint">Inactive components won't appear in employee salary forms</small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          name="description" rows="3">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-hint">Optional description or notes about this component</small>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <a href="{{ route('salary-components.index') }}" class="btn btn-outline-warning me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Create Component</button>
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
    const typeSelect = document.getElementById('component_type');
    const typeHint = document.getElementById('typeHint');

    function updateHint() {
        const type = typeSelect.value;
        if (type === 'basic') {
            typeHint.innerHTML = 'Basic Salary: Base salary (only one allowed). Amounts will be set per employee.';
        } else if (type === 'allowance') {
            typeHint.innerHTML = 'Allowance: Adds to gross salary. Examples: House Allowance, Transport Allowance. Amounts will be set per employee.';
        } else if (type === 'deduction') {
            typeHint.innerHTML = 'Deduction: Subtracts from salary. Examples: Loan Repayment, Salary Advance.';
        } else {
            typeHint.innerHTML = 'Other: Other earnings not classified above.';
        }
    }

    typeSelect.addEventListener('change', updateHint);
    updateHint();
</script>
@endpush
