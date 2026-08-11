{{-- resources/views/employee-salary/bulk-upload.blade.php --}}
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
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Upload Salary Data</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('employee-salary.process-bulk') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label required">Effective Date</label>
                                <input type="date" class="form-control" name="effective_from" value="{{ now()->format('Y-m-d') }}" required>
                                <small class="form-hint">New salary structure will be effective from this date for all employees</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Select Salary Components to Update</label>
                                <div class="row">
                                    @foreach($components as $component)
                                        <div class="col-md-4 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="components[]" value="{{ $component->id }}" id="comp_{{ $component->id }}" checked>
                                                <label class="form-check-label" for="comp_{{ $component->id }}">
                                                    {{ $component->name }}
                                                    @if($component->component_type == 'basic')
                                                        <span class="badge bg-primary">Basic</span>
                                                    @elseif($component->component_type == 'allowance')
                                                        <span class="badge bg-success">Allowance</span>
                                                    @elseif($component->component_type == 'deduction')
                                                        <span class="badge bg-danger">Deduction</span>
                                                    @endif
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <small class="form-hint">Select which components you want to update in this upload</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Upload File</label>
                                <input type="file" class="form-control @error('file') is-invalid @enderror" name="file" accept=".csv,.xlsx,.xls" required>
                                @error('file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-hint">Supported formats: CSV, Excel (.xlsx, .xls). Maximum size: 5MB</small>
                            </div>

                            <div class="alert alert-info">
                                <h5>File Format Instructions:</h5>
                                <ul class="mb-0">
                                    <li>First column must be <strong>employee_code</strong> (required)</li>
                                    <li>Second column can be <strong>employee_name</strong> (optional, for reference)</li>
                                    <li>Each selected salary component should have its own column with the component name</li>
                                    <li>Example columns: employee_code, employee_name, Basic Salary (TZS), House Allowance (TZS)</li>
                                    <li>Enter the actual amount in TZS for each component</li>
                                    <li>Do not use commas in numbers (use 500000 instead of 500,000)</li>
                                </ul>
                            </div>

                            <div class="alert alert-warning">
                                <strong>Note:</strong> This will replace all existing salary structures for the uploaded employees with the new effective date. Previous structures will be archived.
                            </div>

                            <div class="form-footer">
                                <a href="{{ route('employee-salary.download-sample') }}" class="btn btn-outline-info me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                        <polyline points="7 11 12 16 17 11" />
                                        <line x1="12" y1="4" x2="12" y2="16" />
                                    </svg>
                                    {{ __('Download Sample Template') }}
                                </a>
                                <button type="submit" class="btn btn-primary">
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
@endsection
