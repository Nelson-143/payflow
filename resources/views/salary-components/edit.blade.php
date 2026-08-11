{{-- resources/views/salary-components/edit.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Edit Salary Component')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Edit Salary Component') }}: {{ $component->name }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Update salary component details') }}
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs', ['model' => $component])
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <form action="{{ route('salary-components.update', $component->uuid) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Component Details</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Component Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           name="name" value="{{ old('name', $component->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Component Code</label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror"
                                           name="code" value="{{ old('code', $component->code) }}">
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Component Type</label>
                                    <select class="form-select @error('component_type') is-invalid @enderror"
                                            name="component_type" id="component_type" required>
                                        <option value="basic" {{ old('component_type', $component->component_type) == 'basic' ? 'selected' : '' }}>
                                            Basic Salary
                                        </option>
                                        <option value="allowance" {{ old('component_type', $component->component_type) == 'allowance' ? 'selected' : '' }}>Allowance</option>
                                        <option value="other" {{ old('component_type', $component->component_type) == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('component_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-hint" id="typeHint"></small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">Default Amount (TZS)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TZS</span>
                                        <input type="number" class="form-control @error('default_value') is-invalid @enderror"
                                               name="default_value" value="{{ old('default_value', $component->default_value) }}"
                                               step="1000" min="0" required>
                                    </div>
                                    @error('default_value')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_taxable" id="is_taxable" value="1"
                                               {{ old('is_taxable', $component->is_taxable) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_taxable">
                                            {{ __('Taxable') }}
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="affects_nssf_base" id="affects_nssf_base" value="1"
                                               {{ old('affects_nssf_base', $component->affects_nssf_base) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="affects_nssf_base">
                                            {{ __('Affects NSSF Base') }}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_mandatory" id="is_mandatory" value="1"
                                               {{ old('is_mandatory', $component->is_mandatory) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_mandatory">
                                            {{ __('Mandatory for All Employees') }}
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror"
                                           name="sort_order" value="{{ old('sort_order', $component->sort_order) }}">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          name="description" rows="3">{{ old('description', $component->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                                           {{ old('is_active', $component->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        {{ __('Active') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <a href="{{ route('salary-components.index') }}" class="btn btn-outline-warning me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Component</button>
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
            typeHint.innerHTML = 'Basic Salary: Base salary. Only one basic salary component is allowed per company.';
        } else if (type === 'allowance') {
            typeHint.innerHTML = 'Allowance: Fixed amount added to basic salary. This is NOT a percentage, just a fixed amount.';
        } else {
            typeHint.innerHTML = 'Other: Other earnings that are not basic salary or standard allowances.';
        }
    }

    typeSelect.addEventListener('change', updateHint);
    updateHint();
</script>
@endpush
