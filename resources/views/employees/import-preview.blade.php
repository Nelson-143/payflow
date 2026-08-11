{{-- resources/views/employees/import-preview.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Import Preview')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Import Preview & Mapping') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Map your CSV columns to system fields and review the data before importing') }}
                </div>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(count($errors) > 0)
            <div class="alert alert-danger mb-4">
                <h4>{{ __('Validation Errors Found:') }}</h4>
                <ul class="mb-0">
                    @foreach($errors as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('employees.import.process') }}" method="POST">
            @csrf

            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                            <rect x="9" y="3" width="6" height="4" rx="2" />
                            <line x1="9" y1="12" x2="15" y2="12" />
                            <line x1="9" y1="16" x2="15" y2="16" />
                        </svg>
                        {{ __('Column Mapping') }}
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>{{ __('CSV Column') }}</th>
                                    <th>{{ __('Map To System Field') }}</th>
                                    <th>{{ __('Sample Data') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($headers as $header)
                                    @php
                                        $sample = isset($previewData[0][$header]) ? $previewData[0][$header] : '';
                                    @endphp
                                    <tr>
                                        <td class="fw-bold">{{ $header }}</td>
                                        <td>
                                            <select name="mapping[{{ $header }}]" class="form-select form-select-sm">
                                                <option value="">{{ __('-- Skip Column --') }}</option>
                                                <optgroup label="{{ __('Required Fields') }}">
                                                    <option value="first_name" {{ str_contains(strtolower($header), 'first') ? 'selected' : '' }}>First Name *</option>
                                                    <option value="last_name" {{ str_contains(strtolower($header), 'last') ? 'selected' : '' }}>Last Name *</option>
                                                    <option value="branch_uuid" {{ str_contains(strtolower($header), 'branch') ? 'selected' : '' }}>Branch UUID *</option>
                                                    <option value="hire_date" {{ str_contains(strtolower($header), 'hire') || str_contains(strtolower($header), 'start') ? 'selected' : '' }}>Hire Date *</option>
                                                </optgroup>
                                                <optgroup label="{{ __('Personal Information') }}">
                                                    <option value="other_names">Other Names</option>
                                                    <option value="email">Email</option>
                                                    <option value="phone">Phone</option>
                                                    <option value="gender">Gender</option>
                                                    <option value="date_of_birth">Date of Birth</option>
                                                    <option value="marital_status">Marital Status</option>
                                                </optgroup>
                                                <optgroup label="{{ __('Employment Information') }}">
                                                    <option value="department_code">Department Code</option>
                                                    <option value="position_code">Position Code</option>
                                                    <option value="basic_salary">Basic Salary</option>
                                                </optgroup>
                                                <optgroup label="{{ __('Identification') }}">
                                                    <option value="national_id">National ID</option>
                                                    <option value="tax_id">TIN Number</option>
                                                </optgroup>
                                                <optgroup label="{{ __('Address') }}">
                                                    <option value="address">Address</option>
                                                    <option value="city">City</option>
                                                    <option value="region">Region</option>
                                                </optgroup>
                                                <optgroup label="{{ __('Bank Details') }}">
                                                    <option value="bank_name">Bank Name</option>
                                                    <option value="account_holder">Account Holder</option>
                                                    <option value="account_number">Account Number</option>
                                                </optgroup>
                                            </select>
                                        </td>
                                        <td><code>{{ Str::limit($sample, 50) }}</code></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 8v4l3 3" />
                        </svg>
                        {{ __('Data Preview (First 10 rows)') }}
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-vcenter table-bordered">
                            <thead>
                                <tr>
                                    @foreach($headers as $header)
                                        <th>{{ $header }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(array_slice($previewData, 0, 10) as $row)
                                    <tr>
                                        @foreach($headers as $header)
                                            <td>{{ $row[$header] ?? '' }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if(count($previewData) > 10)
                        <div class="text-muted mt-3 text-center">
                            {{ __('Showing first 10 of') }} {{ count($previewData) }} {{ __('rows') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-footer text-end">
                    <a href="{{ route('employees.import') }}" class="btn btn-outline-warning me-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                            <polyline points="7 11 12 16 17 11" />
                            <line x1="12" y1="4" x2="12" y2="16" />
                        </svg>
                        {{ __('Confirm Import') }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
