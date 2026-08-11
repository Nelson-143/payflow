{{-- resources/views/payslip-templates/create.blade.php --}}
@extends('layouts.tabler')

@section('title', 'Create Payslip Template')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    {{ __('Template Design') }}
                </div>
                <h2 class="page-title">
                    {{ __('Create Payslip Template') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Design a professional payslip layout with customizable fields') }}
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="{{ route('payslip-templates.index') }}" class="btn btn-outline-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M9 14l-4 -4l4 -4" />
                        <path d="M5 10h11a4 4 0 1 1 0 8h-1" />
                    </svg>
                    Back to Templates
                </a>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <form action="{{ route('payslip-templates.store') }}" method="POST" id="templateForm">
            @csrf

            <div class="row">
                <!-- Left Column - Main Settings -->
                <div class="col-lg-8">

                    <!-- Template Basics -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M4 4m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v1a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                    <path d="M4 13m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                    <path d="M14 4m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                    <path d="M14 15m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v1a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                </svg>
                                Template Basics
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label required">Template Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           name="name" value="{{ old('name') }}" placeholder="e.g., Standard Payslip" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label required">Template Code</label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror"
                                           name="code" value="{{ old('code') }}" placeholder="e.g., STD-001" required>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                              name="description" rows="2" placeholder="Brief description of this template...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label d-block">Default Template</label>
                                    <label class="form-check form-switch form-switch-lg mt-2">
                                        <input class="form-check-input" type="checkbox" name="is_default" value="1" {{ old('is_default') ? 'checked' : '' }}>
                                        <span class="form-check-label">Set as default</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Presets -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-warning" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M3 12m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                    <path d="M9 8m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                    <path d="M15 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v14a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                    <path d="M4 20l14 0" />
                                </svg>
                                Quick Presets
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Template Style</label>
                                    <select class="form-select" name="template_type" id="template_type">
                                        <option value="custom" {{ old('template_type') == 'custom' ? 'selected' : '' }}>Custom Configuration</option>
                                        <option value="standard" {{ old('template_type') == 'standard' ? 'selected' : '' }}>Standard - Full Details</option>
                                        <option value="compact" {{ old('template_type') == 'compact' ? 'selected' : '' }}>Compact - Essential Only</option>
                                        <option value="detailed" {{ old('template_type') == 'detailed' ? 'selected' : '' }}>Detailed - Complete Breakdown</option>
                                    </select>
                                </div>
                                <div class="col-md-6 d-flex align-items-end">
                                    <div class="alert alert-info bg-info-lt border-0 mb-0 w-100 py-2">
                                        <div class="d-flex">
                                            <div>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                                    <path d="M12 9h.01" />
                                                    <path d="M11 12h1v4h1" />
                                                </svg>
                                            </div>
                                            <div class="text-muted small">
                                                Select a preset to auto-configure fields, then customize as needed.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Field Selection -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M9 11l3 3l8 -8" />
                                    <path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9" />
                                </svg>
                                Field Selection
                            </h3>
                            <div class="card-actions">
                                <button type="button" class="btn btn-sm btn-outline-primary" id="selectAllFields">
                                    Select All
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAllFields">
                                    Clear
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-4">
                                <!-- Employee Details -->
                                <div class="col-md-6">
                                    <div class="card card-sm border-0 bg-light">
                                        <div class="card-header bg-transparent py-2">
                                            <h4 class="card-title fs-6 mb-0">Employee Details</h4>
                                        </div>
                                        <div class="card-body">
                                            @foreach($availableFields['employee_details'] ?? [] as $field => $label)
                                            <label class="form-check mb-2">
                                                <input class="form-check-input field-checkbox" type="checkbox"
                                                       name="fields_config[employee_details][{{ $field }}]"
                                                       id="emp_{{ $field }}" value="1" checked>
                                                <span class="form-check-label">{{ $label }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <!-- Earnings -->
                                <div class="col-md-6">
                                    <div class="card card-sm border-0 bg-light">
                                        <div class="card-header bg-transparent py-2">
                                            <h4 class="card-title fs-6 mb-0">Earnings</h4>
                                        </div>
                                        <div class="card-body">
                                            @foreach($availableFields['earnings'] ?? [] as $field => $label)
                                            <label class="form-check mb-2">
                                                <input class="form-check-input field-checkbox" type="checkbox"
                                                       name="fields_config[earnings][{{ $field }}]"
                                                       id="earning_{{ $field }}" value="1" checked>
                                                <span class="form-check-label">{{ $label }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <!-- Deductions -->
                                <div class="col-md-6">
                                    <div class="card card-sm border-0 bg-light">
                                        <div class="card-header bg-transparent py-2">
                                            <h4 class="card-title fs-6 mb-0">Deductions</h4>
                                        </div>
                                        <div class="card-body">
                                            @foreach($availableFields['deductions'] ?? [] as $field => $label)
                                            <label class="form-check mb-2">
                                                <input class="form-check-input field-checkbox" type="checkbox"
                                                       name="fields_config[deductions][{{ $field }}]"
                                                       id="deduction_{{ $field }}" value="1" checked>
                                                <span class="form-check-label">{{ $label }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <!-- Summary -->
                                <div class="col-md-6">
                                    <div class="card card-sm border-0 bg-light">
                                        <div class="card-header bg-transparent py-2">
                                            <h4 class="card-title fs-6 mb-0">Summary & Totals</h4>
                                        </div>
                                        <div class="card-body">
                                            @foreach($availableFields['summary'] ?? [] as $field => $label)
                                            <label class="form-check mb-2">
                                                <input class="form-check-input field-checkbox" type="checkbox"
                                                       name="fields_config[summary][{{ $field }}]"
                                                       id="summary_{{ $field }}" value="1" checked>
                                                <span class="form-check-label">{{ $label }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <!-- Employer Contributions -->
                                <div class="col-md-6">
                                    <div class="card card-sm border-0 bg-light">
                                        <div class="card-header bg-transparent py-2">
                                            <h4 class="card-title fs-6 mb-0">Employer Contributions</h4>
                                        </div>
                                        <div class="card-body">
                                            @foreach($availableFields['employer_contributions'] ?? [] as $field => $label)
                                            <label class="form-check mb-2">
                                                <input class="form-check-input field-checkbox" type="checkbox"
                                                       name="fields_config[employer_contributions][{{ $field }}]"
                                                       id="contrib_{{ $field }}" value="1">
                                                <span class="form-check-label">{{ $label }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <!-- Additional Options -->
                                <div class="col-md-6">
                                    <div class="card card-sm border-0 bg-light">
                                        <div class="card-header bg-transparent py-2">
                                            <h4 class="card-title fs-6 mb-0">Additional Options</h4>
                                        </div>
                                        <div class="card-body">
                                            @foreach($availableFields['additional'] ?? [] as $field => $label)
                                            <label class="form-check mb-2">
                                                <input class="form-check-input field-checkbox" type="checkbox"
                                                       name="fields_config[additional][{{ $field }}]"
                                                       id="additional_{{ $field }}" value="1" {{ $field == 'disclaimer' ? 'checked' : '' }}>
                                                <span class="form-check-label">{{ $label }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Appearance Settings -->
                <div class="col-lg-4">

                    <!-- Appearance -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-purple" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 21a9 9 0 0 1 0 -18c4.97 0 9 3.582 9 8c0 1.06 -.474 2.078 -1.318 2.828c-.844 .75 -1.989 1.172 -3.182 1.172h-2.5a2 2 0 0 0 -1 3.75a1.3 1.3 0 0 1 -1 2.25" />
                                    <path d="M8.5 10.5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="M12.5 7.5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="M16.5 10.5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                </svg>
                                Appearance
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Primary Color</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" name="color_settings[primary]" value="#1a2744" title="Choose primary color">
                                    <input type="text" class="form-control" value="#1a2744" readonly>
                                </div>
                                <small class="form-hint">Header and accents</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Secondary Color</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" name="color_settings[secondary]" value="#64748b" title="Choose secondary color">
                                    <input type="text" class="form-control" value="#64748b" readonly>
                                </div>
                                <small class="form-hint">Labels and borders</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Success Color</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" name="color_settings[success]" value="#15803d" title="Choose success color">
                                    <input type="text" class="form-control" value="#15803d" readonly>
                                </div>
                                <small class="form-hint">Net pay and positive values</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Danger Color</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" name="color_settings[danger]" value="#dc2626" title="Choose danger color">
                                    <input type="text" class="form-control" value="#dc2626" readonly>
                                </div>
                                <small class="form-hint">Deductions</small>
                            </div>
                        </div>
                    </div>

                    <!-- Header Options -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-info" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                    <path d="M4 8l16 0" />
                                    <path d="M8 4l0 4" />
                                </svg>
                                Header Options
                            </h3>
                        </div>
                        <div class="card-body">
                            <label class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" name="header_settings[show_logo]" value="1" checked>
                                <span class="form-check-label">Show Company Logo</span>
                            </label>
                            <label class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" name="header_settings[show_address]" value="1" checked>
                                <span class="form-check-label">Show Company Address</span>
                            </label>
                            <label class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" name="header_settings[show_contact]" value="1" checked>
                                <span class="form-check-label">Show Contact Information</span>
                            </label>
                            <label class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="header_settings[show_payslip_number]" value="1" checked>
                                <span class="form-check-label">Show Payslip Number</span>
                            </label>
                        </div>
                    </div>

                    <!-- Preview Card -->
                    <div class="card bg-primary-lt border-primary">
                        <div class="card-body">
                            <h4 class="card-title">Preview Template</h4>
                            <p class="text-muted small">Save the template first to see a live preview with sample data.</p>
                            <button type="button" class="btn btn-primary w-100" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 5l0 14" />
                                    <path d="M5 12l14 0" />
                                </svg>
                                Save to Preview
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Bar -->
            <div class="card mt-3">
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <a href="{{ route('payslip-templates.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                    <div class="btn-list">
                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                                <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                <path d="M14 4l0 4l-4 0l0 -4" />
                            </svg>
                            Create Template
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Select All / Deselect All
        document.getElementById('selectAllFields')?.addEventListener('click', function() {
            document.querySelectorAll('.field-checkbox').forEach(cb => cb.checked = true);
        });

        document.getElementById('deselectAllFields')?.addEventListener('click', function() {
            document.querySelectorAll('.field-checkbox').forEach(cb => cb.checked = false);
        });

        // Template Type Presets
        const templateType = document.getElementById('template_type');

        const presets = {
            standard: {
                employee: ['employee_name', 'employee_code', 'position', 'department'],
                earnings: ['basic_salary', 'allowances', 'overtime', 'gross_salary'],
                deductions: ['paye', 'nssf', 'loan_deductions', 'total_deductions'],
                summary: ['gross_salary', 'total_deductions', 'net_salary', 'payment_date'],
                employer: [],
                additional: ['disclaimer']
            },
            compact: {
                employee: ['employee_name', 'employee_code'],
                earnings: ['basic_salary', 'gross_salary'],
                deductions: ['total_deductions'],
                summary: ['gross_salary', 'total_deductions', 'net_salary', 'payment_date'],
                employer: [],
                additional: ['disclaimer']
            },
            detailed: {
                employee: ['employee_name', 'employee_code', 'position', 'department', 'branch', 'bank_details'],
                earnings: ['basic_salary', 'allowances', 'overtime', 'bonuses', 'gross_salary'],
                deductions: ['paye', 'nssf', 'nhif', 'loan_deductions', 'advance_deductions', 'other_deductions', 'total_deductions'],
                summary: ['gross_salary', 'total_deductions', 'net_salary', 'payment_date', 'period'],
                employer: ['nssf_employer', 'nhif_employer', 'total_employer_cost'],
                additional: ['disclaimer', 'signature_line']
            }
        };

        function applyPreset(type) {
            const preset = presets[type];
            if (!preset) return;

            // Clear all first
            document.querySelectorAll('.field-checkbox').forEach(cb => cb.checked = false);

            // Apply preset
            Object.keys(preset).forEach(category => {
                preset[category].forEach(field => {
                    const id = {
                        employee: `emp_${field}`,
                        earnings: `earning_${field}`,
                        deductions: `deduction_${field}`,
                        summary: `summary_${field}`,
                        employer: `contrib_${field}`,
                        additional: `additional_${field}`
                    }[category];

                    const checkbox = document.getElementById(id);
                    if (checkbox) checkbox.checked = true;
                });
            });
        }

        templateType?.addEventListener('change', function() {
            if (this.value !== 'custom') {
                applyPreset(this.value);
            }
        });

        // Sync color pickers with text inputs
        document.querySelectorAll('input[type="color"]').forEach(picker => {
            picker.addEventListener('input', function() {
                this.nextElementSibling.value = this.value;
            });
        });
    });
</script>
@endpush
