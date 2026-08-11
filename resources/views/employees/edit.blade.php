{{-- resources/views/employees/edit.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Edit Employee')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Edit Employee') }}: {{ $employee->full_name }}
                </h2>
            </div>
        </div>

        @include('partials._breadcrumbs', ['model' => $employee])
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <form action="{{ route('employees.update', $employee->uuid) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    {{-- Left Column - Profile Image & Basic Info --}}
                    <div class="col-lg-4">
                        {{-- Profile Image Card --}}
                        <div class="card mb-3">
                            <div class="card-body">
                                <h3 class="card-title">
                                    {{ __('Employee Photo') }}
                                </h3>

                                <div class="text-center mb-3">
                                    <img class="img-account-profile rounded-circle mb-2"
                                         src="{{ $employee->passport_photo ? (filter_var($employee->passport_photo, FILTER_VALIDATE_URL) ? $employee->passport_photo : asset($employee->passport_photo)) : asset('assets/img/demo/user-placeholder.svg') }}"
                                         alt=""
                                         id="image-preview"
                                         style="width: 200px; height: 200px; object-fit: cover;" />
                                </div>

                                <div class="small font-italic text-muted mb-2 text-center">
                                    JPG or PNG no larger than 2 MB
                                </div>

                                <input class="form-control @error('passport_photo') is-invalid @enderror"
                                       type="file"
                                       id="image"
                                       name="passport_photo"
                                       accept="image/*"
                                       onchange="previewImage();">

                                @error('passport_photo')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        {{-- Biometric Information Card --}}
                        <div class="card">
                            <div class="card-body">
                                <h3 class="card-title">
                                    {{ __('Biometric & Identification') }}
                                </h3>

                                <div class="mb-3">
                                    <label for="biometric_id" class="form-label">
                                        {{ __('Biometric Device ID') }}
                                    </label>
                                    <input type="text"
                                           class="form-control @error('biometric_id') is-invalid @enderror"
                                           id="biometric_id"
                                           name="biometric_id"
                                           value="{{ old('biometric_id', $employee->biometric_id) }}"
                                           placeholder="Enter biometric ID from device">
                                    <small class="form-hint">The ID used in the biometric device for this employee</small>
                                    @error('biometric_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="national_id" class="form-label">
                                        {{ __('National ID (NIDA)') }}
                                    </label>
                                    <input type="text"
                                           class="form-control @error('national_id') is-invalid @enderror"
                                           id="national_id"
                                           name="national_id"
                                           value="{{ old('national_id', $employee->national_id) }}"
                                           placeholder="Enter National ID number">
                                    @error('national_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="tax_id" class="form-label">
                                        {{ __('TIN Number') }}
                                    </label>
                                    <input type="text"
                                           class="form-control @error('tax_id') is-invalid @enderror"
                                           id="tax_id"
                                           name="tax_id"
                                           value="{{ old('tax_id', $employee->tax_id) }}"
                                           placeholder="Enter TIN number">
                                    @error('tax_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Employee Status Badge --}}
                                @if($employee->employment_status == 'terminated')
                                <div class="alert alert-danger mt-3">
                                    <strong>{{ __('Terminated Employee') }}</strong><br>
                                    Termination Date: {{ $employee->termination_date?->format('d/m/Y') }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Right Column - Main Form --}}
                    <div class="col-lg-8">
                        {{-- Personal Details Card --}}
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    {{ __('Personal Information') }}
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    {{-- Employee Code (Read-only) --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="employee_code" class="form-label">
                                            {{ __('Employee Code') }}
                                        </label>
                                        <input type="text"
                                               class="form-control bg-light"
                                               id="employee_code"
                                               value="{{ $employee->employee_code }}"
                                               readonly>
                                        <small class="form-hint">Employee code cannot be changed</small>
                                    </div>

                                    {{-- Branch Selection --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="branch_id" class="form-label required">
                                            {{ __('Branch/Location') }}
                                        </label>
                                        <select class="form-select @error('branch_id') is-invalid @enderror"
                                                id="branch_id"
                                                name="branch_id"
                                                required>
                                            <option value="">{{ __('Select Branch') }}</option>
                                            @foreach($branches as $branch)
                                                <option value="{{ $branch->id }}" {{ old('branch_id', $employee->branch_id) == $branch->id ? 'selected' : '' }}>
                                                    {{ $branch->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('branch_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- First Name --}}
                                    <div class="col-md-4 mb-3">
                                        <label for="first_name" class="form-label required">
                                            {{ __('First Name') }}
                                        </label>
                                        <input type="text"
                                               class="form-control @error('first_name') is-invalid @enderror"
                                               id="first_name"
                                               name="first_name"
                                               value="{{ old('first_name', $employee->first_name) }}"
                                               required>
                                        @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Last Name --}}
                                    <div class="col-md-4 mb-3">
                                        <label for="last_name" class="form-label required">
                                            {{ __('Last Name') }}
                                        </label>
                                        <input type="text"
                                               class="form-control @error('last_name') is-invalid @enderror"
                                               id="last_name"
                                               name="last_name"
                                               value="{{ old('last_name', $employee->last_name) }}"
                                               required>
                                        @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Other Names --}}
                                    <div class="col-md-4 mb-3">
                                        <label for="other_names" class="form-label">
                                            {{ __('Other Names') }}
                                        </label>
                                        <input type="text"
                                               class="form-control @error('other_names') is-invalid @enderror"
                                               id="other_names"
                                               name="other_names"
                                               value="{{ old('other_names', $employee->other_names) }}"
                                               placeholder="Optional">
                                        @error('other_names')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Gender --}}
                                    <div class="col-md-4 mb-3">
                                        <label for="gender" class="form-label">
                                            {{ __('Gender') }}
                                        </label>
                                        <select class="form-select @error('gender') is-invalid @enderror"
                                                id="gender"
                                                name="gender">
                                            <option value="">{{ __('Select Gender') }}</option>
                                            <option value="male" {{ old('gender', $employee->gender) == 'male' ? 'selected' : '' }}>{{ __('Male') }}</option>
                                            <option value="female" {{ old('gender', $employee->gender) == 'female' ? 'selected' : '' }}>{{ __('Female') }}</option>
                                        </select>
                                        @error('gender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Date of Birth --}}
                                    <div class="col-md-4 mb-3">
                                        <label for="date_of_birth" class="form-label">
                                            {{ __('Date of Birth') }}
                                        </label>
                                        <input type="date"
                                               class="form-control @error('date_of_birth') is-invalid @enderror"
                                               id="date_of_birth"
                                               name="date_of_birth"
                                               value="{{ old('date_of_birth', $employee->date_of_birth?->format('Y-m-d')) }}">
                                        @error('date_of_birth')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Marital Status --}}
                                    <div class="col-md-4 mb-3">
                                        <label for="marital_status" class="form-label">
                                            {{ __('Marital Status') }}
                                        </label>
                                        <select class="form-select @error('marital_status') is-invalid @enderror"
                                                id="marital_status"
                                                name="marital_status">
                                            <option value="">{{ __('Select Status') }}</option>
                                            <option value="single" {{ old('marital_status', $employee->marital_status) == 'single' ? 'selected' : '' }}>{{ __('Single') }}</option>
                                            <option value="married" {{ old('marital_status', $employee->marital_status) == 'married' ? 'selected' : '' }}>{{ __('Married') }}</option>
                                            <option value="divorced" {{ old('marital_status', $employee->marital_status) == 'divorced' ? 'selected' : '' }}>{{ __('Divorced') }}</option>
                                            <option value="widowed" {{ old('marital_status', $employee->marital_status) == 'widowed' ? 'selected' : '' }}>{{ __('Widowed') }}</option>
                                        </select>
                                        @error('marital_status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Employment Details Card --}}
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    {{ __('Employment Information') }}
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    {{-- Department --}}
                                    <div class="col-md-4 mb-3">
                                        <label for="department_id" class="form-label">
                                            {{ __('Department') }}
                                        </label>
                                        <div class="input-group">
                                            <select class="form-select @error('department_id') is-invalid @enderror"
                                                    id="department_id"
                                                    name="department_id">
                                                <option value="">{{ __('Select Department') }}</option>
                                                @foreach($departments as $department)
                                                    <option value="{{ $department->id }}" {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>
                                                        {{ $department->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#addDepartmentModal">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                            </button>
                                        </div>
                                        @error('department_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Position --}}
                                    <div class="col-md-4 mb-3">
                                        <label for="position_id" class="form-label">
                                            {{ __('Position') }}
                                        </label>
                                        <div class="input-group">
                                            <select class="form-select @error('position_id') is-invalid @enderror"
                                                    id="position_id"
                                                    name="position_id">
                                                <option value="">{{ __('Select Position') }}</option>
                                                @foreach($positions as $position)
                                                    <option value="{{ $position->id }}" {{ old('position_id', $employee->position_id) == $position->id ? 'selected' : '' }}>
                                                        {{ $position->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#addPositionModal">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                            </button>
                                        </div>
                                        @error('position_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Employment Status --}}
                                    <div class="col-md-4 mb-3">
                                        <label for="employment_status" class="form-label required">
                                            {{ __('Employment Status') }}
                                        </label>
                                        <select class="form-select @error('employment_status') is-invalid @enderror"
                                                id="employment_status"
                                                name="employment_status"
                                                required>
                                            <option value="active" {{ old('employment_status', $employee->employment_status) == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                            <option value="on_leave" {{ old('employment_status', $employee->employment_status) == 'on_leave' ? 'selected' : '' }}>{{ __('On Leave') }}</option>
                                            <option value="suspended" {{ old('employment_status', $employee->employment_status) == 'suspended' ? 'selected' : '' }}>{{ __('Suspended') }}</option>
                                            <option value="terminated" {{ old('employment_status', $employee->employment_status) == 'terminated' ? 'selected' : '' }}>{{ __('Terminated') }}</option>
                                        </select>
                                        @error('employment_status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Hire Date --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="hire_date" class="form-label required">
                                            {{ __('Hire Date') }}
                                        </label>
                                        <input type="date"
                                               class="form-control @error('hire_date') is-invalid @enderror"
                                               id="hire_date"
                                               name="hire_date"
                                               value="{{ old('hire_date', $employee->hire_date?->format('Y-m-d')) }}"
                                               required>
                                        @error('hire_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Termination Date (shown only if terminated) --}}
                                    @if($employee->employment_status == 'terminated')
                                    <div class="col-md-6 mb-3">
                                        <label for="termination_date" class="form-label">
                                            {{ __('Termination Date') }}
                                        </label>
                                        <input type="date"
                                               class="form-control bg-light"
                                               id="termination_date"
                                               value="{{ $employee->termination_date?->format('Y-m-d') }}"
                                               readonly>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- resources/views/employees/edit.blade.php --}}
{{-- Contact Information Card Section --}}

{{-- Contact Information Card --}}
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">
            {{ __('Contact Information') }}
        </h3>
    </div>
    <div class="card-body">
        <div class="row">
            {{-- Email Address --}}
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">
                    {{ __('Email Address') }}
                </label>
                <input type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       id="email"
                       name="email"
                       value="{{ old('email', $emailContact->value ?? '') }}"
                       placeholder="employee@company.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-hint">Primary email address</small>
            </div>

            {{-- Phone Number --}}
            <div class="col-md-6 mb-3">
                <label for="phone" class="form-label">
                    {{ __('Phone Number') }}
                </label>
                <input type="text"
                       class="form-control @error('phone') is-invalid @enderror"
                       id="phone"
                       name="phone"
                       value="{{ old('phone', $phoneContact->value ?? '') }}"
                       placeholder="+255 XXX XXX XXX">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-hint">Primary phone number</small>
            </div>
        </div>

        {{-- Emergency Contact --}}
        <div class="row mt-3">
            <div class="col-md-12">
                <label class="form-label">{{ __('Emergency Contact') }}</label>
            </div>
            <div class="col-md-6 mb-3">
                <input type="text"
                       class="form-control"
                       name="emergency_name"
                       value="{{ old('emergency_name', $emergencyContact->name ?? '') }}"
                       placeholder="Full Name">
                <small class="form-hint">Emergency contact person's name</small>
            </div>
            <div class="col-md-6 mb-3">
                <input type="text"
                       class="form-control"
                       name="emergency_phone"
                       value="{{ old('emergency_phone', $emergencyContact->value ?? '') }}"
                       placeholder="Phone Number">
                <small class="form-hint">Emergency contact phone number</small>
            </div>
        </div>

        {{-- Residential Address --}}
        <div class="row mt-3">
            <div class="col-md-12 mb-3">
                <label for="address" class="form-label">
                    {{ __('Residential Address') }}
                </label>
                <textarea name="address"
                          id="address"
                          rows="3"
                          class="form-control @error('address') is-invalid @enderror"
                          placeholder="Physical address">{{ old('address', $residentialAddress->address ?? '') }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <input type="text"
                       class="form-control"
                       name="city"
                       value="{{ old('city', $residentialAddress->city ?? '') }}"
                       placeholder="City">
            </div>
            <div class="col-md-4 mb-3">
                <input type="text"
                       class="form-control"
                       name="region"
                       value="{{ old('region', $residentialAddress->region ?? '') }}"
                       placeholder="Region">
            </div>
            <div class="col-md-4 mb-3">
                <input type="text"
                       class="form-control"
                       name="postal_code"
                       value="{{ old('postal_code', $residentialAddress->postal_code ?? '') }}"
                       placeholder="Postal Code">
            </div>
        </div>
    </div>
</div>

{{-- Bank Information Card --}}
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">
            {{ __('Bank Information') }}
        </h3>
        <div class="card-actions">
            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addBankModal">
                <i class="ti ti-plus"></i> {{ __('Add New Bank') }}
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="bank_id" class="form-label">
                    {{ __('Bank Name') }}
                </label>
                <select class="form-select @error('bank_id') is-invalid @enderror"
                        id="bank_id"
                        name="bank_id">
                    <option value="">{{ __('Select Bank') }}</option>
                    @foreach($banks as $bank)
                        <option value="{{ $bank->id }}" {{ old('bank_id', $activeBankDetail->bank_id ?? '') == $bank->id ? 'selected' : '' }}>
                            {{ $bank->name }}
                        </option>
                    @endforeach
                </select>
                @error('bank_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="bank_branch" class="form-label">
                    {{ __('Bank Branch') }}
                </label>
                <input type="text"
                       class="form-control @error('bank_branch') is-invalid @enderror"
                       id="bank_branch"
                       name="bank_branch"
                       value="{{ old('bank_branch', $activeBankDetail->bank_branch ?? '') }}"
                       placeholder="Branch name">
                @error('bank_branch')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="account_holder" class="form-label">
                    {{ __('Account Holder Name') }}
                </label>
                <input type="text"
                       class="form-control @error('account_holder') is-invalid @enderror"
                       id="account_holder"
                       name="account_holder"
                       value="{{ old('account_holder', $activeBankDetail->account_name ?? '') }}"
                       placeholder="Name as on bank account">
                @error('account_holder')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="account_number" class="form-label">
                    {{ __('Account Number') }}
                </label>
                <input type="text"
                       class="form-control @error('account_number') is-invalid @enderror"
                       id="account_number"
                       name="account_number"
                       value="{{ old('account_number', $activeBankDetail->account_number ?? '') }}"
                       placeholder="Bank account number">
                @error('account_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>

                        {{-- Bank Details Card --}}
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    {{ __('Bank Information') }}
                                </h3>
                                <div class="card-actions">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addBankModal">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <line x1="12" y1="5" x2="12" y2="19" />
                                            <line x1="5" y1="12" x2="19" y2="12" />
                                        </svg>
                                        {{ __('Add New Bank') }}
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                @php
                                    $activeBank = $activeBankDetail;
                                @endphp
                                <div class="row">
                                    {{-- Bank Selection --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="bank_id" class="form-label">
                                            {{ __('Bank Name') }}
                                        </label>
                                        <select class="form-select @error('bank_id') is-invalid @enderror"
                                                id="bank_id"
                                                name="bank_id">
                                            <option value="">{{ __('Select Bank') }}</option>
                                            @foreach($banks as $bank)
                                                <option value="{{ $bank->id }}" {{ old('bank_id', $activeBank->bank_id ?? '') == $bank->id ? 'selected' : '' }}>
                                                    {{ $bank->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('bank_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Bank Branch --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="bank_branch" class="form-label">
                                            {{ __('Bank Branch') }}
                                        </label>
                                        <input type="text"
                                               class="form-control @error('bank_branch') is-invalid @enderror"
                                               id="bank_branch"
                                               name="bank_branch"
                                               value="{{ old('bank_branch', $activeBank->bank_branch ?? '') }}"
                                               placeholder="Branch name">
                                        @error('bank_branch')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Account Holder --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="account_holder" class="form-label">
                                            {{ __('Account Holder Name') }}
                                        </label>
                                        <input type="text"
                                               class="form-control @error('account_holder') is-invalid @enderror"
                                               id="account_holder"
                                               name="account_holder"
                                               value="{{ old('account_holder', $activeBank->account_name ?? '') }}"
                                               placeholder="Name as on bank account">
                                        @error('account_holder')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Account Number --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="account_number" class="form-label">
                                            {{ __('Account Number') }}
                                        </label>
                                        <input type="text"
                                               class="form-control @error('account_number') is-invalid @enderror"
                                               id="account_number"
                                               name="account_number"
                                               value="{{ old('account_number', $activeBank->account_number ?? '') }}"
                                               placeholder="Bank account number">
                                        @error('account_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                      {{-- User Account Information Card --}}
@if($employee->user)
    {{-- Case 1: Employee already has a user account --}}
    <div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title">{{ __('User Account') }}</h3>
            <div class="card-actions">
                <span class="badge bg-success">Active</span>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">{{ __('Username') }}</label>
                    <input type="text" class="form-control bg-light" value="{{ $employee->user->username }}" readonly>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">{{ __('Email') }}</label>
                    <input type="text" class="form-control bg-light" value="{{ $employee->user->email }}" readonly>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">{{ __('Last Login') }}</label>
                    <input type="text" class="form-control bg-light"
                           value="{{ $employee->user->last_login ? $employee->user->last_login->format('d/m/Y H:i') : 'Never' }}"
                           readonly>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-12">
                    <button type="button" class="btn btn-sm btn-warning resend-welcome" data-uuid="{{ $employee->uuid }}">
                        {{ __('Resend Welcome Email') }}
                    </button>
                    <button type="button" class="btn btn-sm btn-danger revoke-access ms-2" data-uuid="{{ $employee->uuid }}" data-name="{{ $employee->full_name }}">
                        {{ __('Revoke Access') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
@elseif($portalEnabled)
    {{-- Case 2: Portal enabled, employee has no account --}}
    <div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title">{{ __('Grant Portal Access') }}</h3>
            <div class="card-actions">
                <span class="badge bg-info">Available</span>
            </div>
        </div>
        <div class="card-body">
            <div class="alert alert-info d-flex">
                <div class="ms-2">
                    <strong>{{ __('Employee does not have portal access') }}</strong><br>
                    {{ __('Grant access to allow this employee to log into the system.') }}
                </div>
            </div>
            <button type="button" class="btn btn-success w-100 grant-access" data-uuid="{{ $employee->uuid }}" data-name="{{ $employee->full_name }}">
                {{ __('Grant Portal Access') }}
            </button>
        </div>
    </div>
@else
    {{-- Case 3: Portal disabled --}}
    <div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title">{{ __('Portal Access') }}</h3>
        </div>
        <div class="card-body">
            <div class="alert alert-secondary d-flex">
                <div class="ms-2">
                    <strong>{{ __('Portal Access Disabled') }}</strong><br>
                    {{ __('Your account does not have portal access enabled. Please contact your administrator to enable this feature.') }}
                </div>
            </div>
        </div>
    </div>
@endif


                        {{-- Form Actions --}}
                        <div class="card">
                            <div class="card-footer text-end">
                                <button class="btn btn-primary" type="submit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 5l0 14" />
                                        <path d="M5 12l14 0" />
                                    </svg>
                                    {{ __('Update Employee') }}
                                </button>

                                <a class="btn btn-outline-warning" href="{{ route('employees.show', $employee->uuid) }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <line x1="18" y1="6" x2="6" y2="18" />
                                        <line x1="6" y1="6" x2="18" y2="18" />
                                    </svg>
                                    {{ __('Cancel') }}
                                </a>

                                @if($employee->employment_status != 'terminated')
                                <button type="button" class="btn btn-danger" onclick="showTerminateModal()">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <line x1="4" y1="7" x2="20" y2="7" />
                                        <line x1="10" y1="11" x2="10" y2="17" />
                                        <line x1="14" y1="11" x2="14" y2="17" />
                                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                    </svg>
                                    {{ __('Terminate') }}
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ============ MODALS (Added Missing Ones) ============ --}}

{{-- Add Bank Modal --}}
<div class="modal modal-blur fade" id="addBankModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Add New Bank') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('banks.store') }}" method="POST" id="addBankForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="bank_name" class="form-label required">{{ __('Bank Name') }}</label>
                        <input type="text" class="form-control" name="name" id="bank_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="bank_code" class="form-label">{{ __('Bank Code') }}</label>
                        <input type="text" class="form-control" name="code" id="bank_code">
                    </div>
                    <div class="mb-3">
                        <label for="swift_code" class="form-label">{{ __('SWIFT Code') }}</label>
                        <input type="text" class="form-control" name="swift_code" id="swift_code">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="btn btn-primary ms-auto" id="submitBank">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        {{ __('Add Bank') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add Position Modal (WAS MISSING - NOW ADDED) --}}
<div class="modal modal-blur fade" id="addPositionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Add New Position') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('positions.store') }}" method="POST" id="addPositionForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="position_title" class="form-label required">{{ __('Position Title') }}</label>
                        <input type="text" class="form-control" name="title" id="position_title" required placeholder="e.g., Software Engineer">
                    </div>
                    <div class="mb-3">
                        <label for="position_department" class="form-label">{{ __('Department') }}</label>
                        <select class="form-select" name="department_id" id="position_department">
                            <option value="">{{ __('Select Department (Optional)') }}</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="position_description" class="form-label">{{ __('Description') }}</label>
                        <textarea class="form-control" name="description" id="position_description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary ms-auto" id="submitPosition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        {{ __('Add Position') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add Department Modal (WAS MISSING - NOW ADDED) --}}
<div class="modal modal-blur fade" id="addDepartmentModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Add New Department') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('departments.store') }}" method="POST" id="addDepartmentForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="department_name" class="form-label required">{{ __('Department Name') }}</label>
                        <input type="text" class="form-control" name="name" id="department_name" required placeholder="e.g., Engineering">
                    </div>
                    <div class="mb-3">
                        <label for="department_code" class="form-label">{{ __('Department Code') }}</label>
                        <input type="text" class="form-control" name="code" id="department_code" placeholder="e.g., ENG">
                    </div>
                    <div class="mb-3">
                        <label for="department_description" class="form-label">{{ __('Description') }}</label>
                        <textarea class="form-control" name="description" id="department_description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary ms-auto" id="submitDepartment">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        {{ __('Add Department') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Termination Modal --}}
<div class="modal modal-blur fade" id="terminate-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 9v4" />
                    <path d="M12 17h.01" />
                    <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9-9 9-9-1.8-9-9 1.8-9 9-9z" />
                </svg>
                <h3>{{ __('Terminate Employee') }}</h3>
                <div class="text-secondary">
                    {{ __('Are you sure you want to terminate') }} <strong>{{ $employee->full_name }}</strong>?
                    <br>
                    {{ __('This action cannot be undone.') }}
                </div>

                <form action="{{ route('employees.terminate', $employee->uuid) }}" method="POST" class="mt-3">
                    @csrf
                    <div class="mb-3">
                        <label for="termination_date" class="form-label required">{{ __('Termination Date') }}</label>
                        <input type="date" class="form-control" name="termination_date" value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="termination_reason" class="form-label required">{{ __('Reason') }}</label>
                        <textarea class="form-control" name="termination_reason" rows="3" required placeholder="Enter termination reason"></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        {{ __('Confirm Termination') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@pushonce('page-scripts')
<script src="{{ asset('assets/js/img-preview.js') }}"></script>
<script>
    // Image preview function
    function previewImage() {
        const image = document.querySelector('#image');
        const preview = document.querySelector('#image-preview');

        if (image.files && image.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
            }

            reader.readAsDataURL(image.files[0]);
        }
    }

    function showTerminateModal() {
        var modal = new bootstrap.Modal(document.getElementById('terminate-modal'));
        modal.show();
    }

    // Grant Access
    document.querySelectorAll('.grant-access').forEach(btn => {
        btn.addEventListener('click', function() {
            const uuid = this.dataset.uuid;
            const name = this.dataset.name;

            if (confirm(`Grant portal access to ${name}? A welcome email will be sent.`)) {
                fetch(`/employees/${uuid}/grant-access`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Error granting access');
                    }
                })
                .catch(error => {
                    alert('Error granting access. Please try again.');
                    console.error(error);
                });
            }
        });
    });

    // Revoke Access
    document.querySelectorAll('.revoke-access').forEach(btn => {
        btn.addEventListener('click', function() {
            const uuid = this.dataset.uuid;
            const name = this.dataset.name;

            if (confirm(`Revoke portal access from ${name}? They will no longer be able to log in.`)) {
                fetch(`/employees/${uuid}/revoke-access`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Error revoking access');
                    }
                })
                .catch(error => {
                    alert('Error revoking access. Please try again.');
                    console.error(error);
                });
            }
        });
    });

    // Resend Welcome Email
    document.querySelectorAll('.resend-welcome').forEach(btn => {
        btn.addEventListener('click', function() {
            const uuid = this.dataset.uuid;

            if (confirm('Resend welcome email to this employee? A new password will be generated.')) {
                fetch(`/employees/${uuid}/resend-welcome`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Welcome email resent successfully!');
                    } else {
                        alert(data.message || 'Error resending email');
                    }
                })
                .catch(error => {
                    alert('Error resending email. Please try again.');
                    console.error(error);
                });
            }
        });
    });

    // Handle bank form submission via AJAX
    document.getElementById('addBankForm')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);
        const submitBtn = document.getElementById('submitBank');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __("Adding...") }}';

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('bank_id');
                const option = document.createElement('option');
                option.value = data.bank.id;
                option.text = data.bank.name;
                option.selected = true;
                select.appendChild(option);

                bootstrap.Modal.getInstance(document.getElementById('addBankModal')).hide();
                form.reset();
                alert('{{ __("Bank added successfully!") }}');
            } else {
                if (data.errors) {
                    let errorMsg = Object.values(data.errors).flat().join('\n');
                    alert('{{ __("Error:") }}\n' + errorMsg);
                } else {
                    alert('{{ __("Error adding bank. Please try again.") }}');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('{{ __("Error adding bank. Please try again.") }}');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg> {{ __("Add Bank") }}';
        });
    });

    // Handle Position form submission via AJAX
    document.getElementById('addPositionForm')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);
        const submitBtn = document.getElementById('submitPosition');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __("Adding...") }}';

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('position_id');
                const option = document.createElement('option');
                option.value = data.position.id;
                option.text = data.position.title;
                option.selected = true;
                select.appendChild(option);

                bootstrap.Modal.getInstance(document.getElementById('addPositionModal')).hide();
                form.reset();
                alert('{{ __("Position added successfully!") }}');
            } else {
                if (data.errors) {
                    let errorMsg = Object.values(data.errors).flat().join('\n');
                    alert('{{ __("Error:") }}\n' + errorMsg);
                } else {
                    alert('{{ __("Error adding position. Please try again.") }}');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('{{ __("Error adding position. Please try again.") }}');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> {{ __("Add Position") }}';
        });
    });

    // Handle Department form submission via AJAX
    document.getElementById('addDepartmentForm')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);
        const submitBtn = document.getElementById('submitDepartment');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __("Adding...") }}';

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update both department selects (main form + position modal)
                const selects = [
                    document.getElementById('department_id'),
                    document.getElementById('position_department')
                ].filter(el => el !== null);

                selects.forEach(select => {
                    const option = document.createElement('option');
                    option.value = data.department.id;
                    option.text = data.department.name;
                    option.selected = true;
                    select.appendChild(option);
                });

                bootstrap.Modal.getInstance(document.getElementById('addDepartmentModal')).hide();
                form.reset();
                alert('{{ __("Department added successfully!") }}');
            } else {
                if (data.errors) {
                    let errorMsg = Object.values(data.errors).flat().join('\n');
                    alert('{{ __("Error:") }}\n' + errorMsg);
                } else {
                    alert('{{ __("Error adding department. Please try again.") }}');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('{{ __("Error adding department. Please try again.") }}');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> {{ __("Add Department") }}';
        });
    });
</script>
@endpushonce
