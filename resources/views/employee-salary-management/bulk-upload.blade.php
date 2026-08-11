{{-- resources/views/employee-salary-management/bulk-upload.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Bulk Salary Upload')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Bulk Salary Upload') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Upload salary data for multiple employees at once') }}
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
                {{-- Upload Card --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                <polyline points="7 11 12 16 17 11" />
                                <line x1="12" y1="4" x2="12" y2="16" />
                            </svg>
                            {{ __('Upload Salary Data') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('employee-salary.process-bulk') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label required">{{ __('Effective Date') }}</label>
                                <input type="date" class="form-control @error('effective_from') is-invalid @enderror"
                                       name="effective_from" value="{{ now()->format('Y-m-d') }}" required>
                                @error('effective_from')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-hint">New salary structure will be effective from this date for all employees</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">{{ __('Select Salary Components to Update') }}</label>
                                <div class="row">
                                    @foreach($components as $component)
                                        <div class="col-md-4 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="components[]" value="{{ $component->id }}" id="comp_{{ $component->id }}" checked>
                                                <label class="form-check-label" for="comp_{{ $component->id }}">
                                                    {{ $component->name }}
                                                    @if($component->component_type == 'basic')
                                                        <span class="badge bg-primary ms-1">Basic</span>
                                                    @elseif($component->component_type == 'allowance')
                                                        <span class="badge bg-success ms-1">Allowance</span>
                                                    @elseif($component->component_type == 'deduction')
                                                        <span class="badge bg-danger ms-1">Deduction</span>
                                                    @endif
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <small class="form-hint">Select which components you want to update in this upload</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">{{ __('Upload File') }}</label>
                                <input type="file" class="form-control @error('file') is-invalid @enderror"
                                       name="file" accept=".csv,.xlsx,.xls" required>
                                @error('file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-hint">Supported formats: CSV, Excel (.xlsx, .xls). Maximum size: 5MB</small>
                            </div>

                            {{-- Instructions Card --}}
                            <div class="alert alert-info mt-3">
                                <h5 class="mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 8v4l3 3" />
                                    </svg>
                                    {{ __('File Format Instructions') }}
                                </h5>
                                <ul class="mb-0">
                                    <li><strong>First column must be <code>employee_code</code></strong> - This is required and must match existing employee codes</li>
                                    <li><strong>Second column can be <code>employee_name</code></strong> - Optional, for reference only</li>
                                    <li><strong>Each selected salary component should have its own column</strong> - Use the exact component name as column header</li>
                                    <li><strong>Example column headers:</strong> employee_code, employee_name, Basic Salary, House Allowance, Transport Allowance</li>
                                    <li><strong>Enter the actual amount in TZS</strong> - Use numbers only, no commas (e.g., 500000 not 500,000)</li>
                                    <li><strong>Leave amount blank or 0</strong> if the component does not apply to the employee</li>
                                    <li><strong>Save as CSV (UTF-8)</strong> before uploading for best compatibility</li>
                                </ul>
                            </div>

                            <div class="alert alert-warning mt-3">
                                <h5 class="mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <circle cx="12" cy="12" r="9" />
                                        <line x1="12" y1="8" x2="12" y2="12" />
                                        <line x1="12" y1="16" x2="12.01" y2="16" />
                                    </svg>
                                    {{ __('Important Notes') }}
                                </h5>
                                <ul class="mb-0">
                                    <li>This will replace all existing salary structures for the uploaded employees with the new effective date</li>
                                    <li>Previous salary structures will be archived in the history</li>
                                    <li>Only selected components will be updated - others remain unchanged</li>
                                    <li>If an employee is not in the file, their salary structure remains unchanged</li>
                                    <li>Invalid rows will be skipped with error messages shown in the result</li>
                                </ul>
                            </div>

                            <div class="form-footer mt-4">
                                <a href="{{ route('employee-salary.download-sample') }}" class="btn btn-outline-info me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                        <polyline points="7 11 12 16 17 11" />
                                        <line x1="12" y1="4" x2="12" y2="16" />
                                    </svg>
                                    {{ __('Download Sample Template') }}
                                </a>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                        <polyline points="7 11 12 16 17 11" />
                                        <line x1="12" y1="4" x2="12" y2="16" />
                                    </svg>
                                    {{ __('Upload & Process') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Result Modal (will show after upload if needed) --}}
@if(session('import_result'))
<div class="modal modal-blur fade show" id="resultModal" tabindex="-1" role="dialog" style="display: block;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Import Results') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="location.reload()"></button>
            </div>
            <div class="modal-body">
                @if(session('import_result.success') > 0)
                    <div class="alert alert-success">
                        <strong>{{ __('Successfully imported:') }}</strong> {{ session('import_result.success') }} employees
                    </div>
                @endif
                @if(session('import_result.failed') > 0)
                    <div class="alert alert-danger">
                        <strong>{{ __('Failed:') }}</strong> {{ session('import_result.failed') }} employees
                        @if(count(session('import_result.errors')) > 0)
                            <ul class="mt-2 mb-0">
                                @foreach(session('import_result.errors') as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" onclick="location.reload()">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modal = document.getElementById('resultModal');
        if (modal) {
            setTimeout(function() {
                modal.style.display = 'none';
                location.reload();
            }, 5000);
        }
    });
</script>
@endif

@endsection

@push('page-scripts')
<script>
    // Form submission loading state
    document.getElementById('uploadForm')?.addEventListener('submit', function() {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';
    });
</script>
@endpush
