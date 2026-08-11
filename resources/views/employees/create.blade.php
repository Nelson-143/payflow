{{-- resources/views/employees/create.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Create Employee')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Create New Employee') }}
                </h2>
            </div>
        </div>

        @include('partials._breadcrumbs')
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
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
                                         src="{{ asset('assets/img/demo/user-placeholder.svg') }}"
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
                                           value="{{ old('biometric_id') }}"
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
                                           value="{{ old('national_id') }}"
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
                                           value="{{ old('tax_id') }}"
                                           placeholder="Enter TIN number">
                                    @error('tax_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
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
                                    {{-- Employee Code --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="employee_code" class="form-label">
                                            {{ __('Employee Code') }}
                                        </label>
                                        <input type="text"
                                               class="form-control @error('employee_code') is-invalid @enderror"
                                               id="employee_code"
                                               name="employee_code"
                                               value="{{ old('employee_code') }}"
                                               placeholder="Auto-generated if empty">
                                        <small class="form-hint">Leave empty for auto-generation</small>
                                        @error('employee_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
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
                                                <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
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
                                               value="{{ old('first_name') }}"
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
                                               value="{{ old('last_name') }}"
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
                                               value="{{ old('other_names') }}"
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
                                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>{{ __('Male') }}</option>
                                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>{{ __('Female') }}</option>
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
                                               value="{{ old('date_of_birth') }}">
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
                                            <option value="single" {{ old('marital_status') == 'single' ? 'selected' : '' }}>{{ __('Single') }}</option>
                                            <option value="married" {{ old('marital_status') == 'married' ? 'selected' : '' }}>{{ __('Married') }}</option>
                                            <option value="divorced" {{ old('marital_status') == 'divorced' ? 'selected' : '' }}>{{ __('Divorced') }}</option>
                                            <option value="widowed" {{ old('marital_status') == 'widowed' ? 'selected' : '' }}>{{ __('Widowed') }}</option>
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
                                                <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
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
                                                <option value="{{ $position->id }}" {{ old('position_id') == $position->id ? 'selected' : '' }}>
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
                                            <option value="active" {{ old('employment_status') == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                            <option value="on_leave" {{ old('employment_status') == 'on_leave' ? 'selected' : '' }}>{{ __('On Leave') }}</option>
                                            <option value="suspended" {{ old('employment_status') == 'suspended' ? 'selected' : '' }}>{{ __('Suspended') }}</option>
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
                                               value="{{ old('hire_date') }}"
                                               required>
                                        @error('hire_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Contact Information Card --}}
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    {{ __('Contact Information') }}
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    {{-- Primary Email --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">
                                            {{ __('Email Address') }}
                                        </label>
                                        <input type="email"
                                               class="form-control @error('email') is-invalid @enderror"
                                               id="email"
                                               name="email"
                                               value="{{ old('email') }}"
                                               placeholder="employee@company.com">
                                        @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Primary Phone --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">
                                            {{ __('Phone Number') }}
                                        </label>
                                        <input type="text"
                                               class="form-control @error('phone') is-invalid @enderror"
                                               id="phone"
                                               name="phone"
                                               value="{{ old('phone') }}"
                                               placeholder="+255 XXX XXX XXX">
                                        @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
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
                                               value="{{ old('emergency_name') }}"
                                               placeholder="Full Name">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <input type="text"
                                               class="form-control"
                                               name="emergency_phone"
                                               value="{{ old('emergency_phone') }}"
                                               placeholder="Phone Number">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <textarea name="emergency_address"
                                                  class="form-control"
                                                  rows="2"
                                                  placeholder="Emergency Contact Address">{{ old('emergency_address') }}</textarea>
                                    </div>
                                </div>

                                {{-- Address --}}
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="address" class="form-label">
                                            {{ __('Residential Address') }}
                                        </label>
                                        <textarea name="address"
                                                  id="address"
                                                  rows="3"
                                                  class="form-control @error('address') is-invalid @enderror"
                                                  placeholder="Physical address">{{ old('address') }}</textarea>
                                        @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <input type="text"
                                               class="form-control"
                                               name="city"
                                               value="{{ old('city') }}"
                                               placeholder="City">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <input type="text"
                                               class="form-control"
                                               name="region"
                                               value="{{ old('region') }}"
                                               placeholder="Region">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <input type="text"
                                               class="form-control"
                                               name="postal_code"
                                               value="{{ old('postal_code') }}"
                                               placeholder="Postal Code">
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
                                                <option value="{{ $bank->id }}" {{ old('bank_id') == $bank->id ? 'selected' : '' }}>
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
                                               value="{{ old('bank_branch') }}"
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
                                               value="{{ old('account_holder') }}"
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
                                               value="{{ old('account_number') }}"
                                               placeholder="Bank account number">
                                        @error('account_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>



                        {{-- User Account Creation Card - ONLY if portal access is enabled --}}
                       @if($portalEnabled)
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    {{ __('User Account') }}
                                </h3>
                                <div class="card-actions">
                                    <span class="badge bg-info">Portal Access Available</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   id="create_user_account"
                                                   name="create_user_account"
                                                   value="1"
                                                   {{ old('create_user_account') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="create_user_account">
                                                {{ __('Create user account for this employee') }}
                                            </label>
                                        </div>
                                        <small class="form-hint">
                                            This will allow the employee to log into the system. A welcome email will be sent.
                                        </small>
                                    </div>
                                </div>

                                <div id="user_account_fields" style="display: {{ old('create_user_account') ? 'block' : 'none' }};">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="username" class="form-label required">
                                                {{ __('Username') }}
                                            </label>
                                            <input type="text"
                                                   class="form-control @error('username') is-invalid @enderror"
                                                   id="username"
                                                   name="username"
                                                   value="{{ old('username') }}"
                                                   placeholder="Enter username">
                                            @error('username')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="user_email" class="form-label required">
                                                {{ __('Email') }}
                                            </label>
                                            <input type="email"
                                                   class="form-control @error('user_email') is-invalid @enderror"
                                                   id="user_email"
                                                   name="user_email"
                                                   value="{{ old('user_email') }}"
                                                   placeholder="user@company.com">
                                            @error('user_email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="password" class="form-label required">
                                                {{ __('Password') }}
                                            </label>
                                            <input type="password"
                                                   class="form-control @error('password') is-invalid @enderror"
                                                   id="password"
                                                   name="password"
                                                   placeholder="Enter password">
                                            <small class="form-hint">Leave empty for auto-generated password</small>
                                            @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="password_confirmation" class="form-label">
                                                {{ __('Confirm Password') }}
                                            </label>
                                            <input type="password"
                                                   class="form-control"
                                                   id="password_confirmation"
                                                   name="password_confirmation"
                                                   placeholder="Confirm password">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                        {{-- Show message if portal access is disabled --}}
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">
                                    {{ __('User Account') }}
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <div class="d-flex">
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <circle cx="12" cy="12" r="9" />
                                                <line x1="12" y1="8" x2="12" y2="12" />
                                                <line x1="12" y1="16" x2="12.01" y2="16" />
                                            </svg>
                                        </div>
                                        <div class="ms-2">
                                            <strong>{{ __('Portal Access Not Available') }}</strong><br>
                                            {{ __('Your account does not have portal access enabled. Please contact your administrator to enable this feature.') }}
                                        </div>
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
                                        <line x1="12" y1="5" x2="12" y2="19" />
                                        <line x1="5" y1="12" x2="19" y2="12" />
                                    </svg>
                                    {{ __('Create Employee') }}
                                </button>

                                <a class="btn btn-outline-warning" href="{{ route('employees.index') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <line x1="18" y1="6" x2="6" y2="18" />
                                        <line x1="6" y1="6" x2="18" y2="18" />
                                    </svg>
                                    {{ __('Cancel') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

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
{{-- Add Position Modal --}}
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

{{-- Add Department Modal --}}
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
@endsection

@pushonce('page-scripts')
<script src="{{ asset('assets/js/img-preview.js') }}"></script>
<script>
    // Toggle user account fields
    const createUserAccountCheckbox = document.getElementById('create_user_account');
    if (createUserAccountCheckbox) {
        createUserAccountCheckbox.addEventListener('change', function() {
            document.getElementById('user_account_fields').style.display = this.checked ? 'block' : 'none';

            // Toggle required attributes
            const username = document.getElementById('username');
            const userEmail = document.getElementById('user_email');
            const password = document.getElementById('password');

            if (this.checked) {
                if (username) username.setAttribute('required', 'required');
                if (userEmail) userEmail.setAttribute('required', 'required');
                // Password is optional - auto-generate if empty
            } else {
                if (username) username.removeAttribute('required');
                if (userEmail) userEmail.removeAttribute('required');
                if (password) password.removeAttribute('required');
            }
        });
    }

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
                alert('{{ __("Error adding bank. Please try again.") }}');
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

            // Show success toast/alert
            alert('{{ __("Position added successfully!") }}');
        } else {
            // Show validation errors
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
