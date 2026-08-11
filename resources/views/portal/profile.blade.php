{{-- resources/views/portal/profile.blade.php --}}
@extends('layouts.portal')
@section('title', 'My Profile')

@push('page-styles')
<style>
.profile-hero {
    background: #0D1B2A; /* deep midnight blue */
    border-radius: var(--tblr-border-radius-lg, 8px);
    position: relative;
    overflow: hidden;
}


    .profile-hero::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 200px; height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,0.07);
        pointer-events: none;
    }
    .profile-hero::after {
        content: '';
        position: absolute;
        bottom: -60px; right: 60px;
        width: 160px; height: 160px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
        pointer-events: none;
    }
    .avatar-profile {
        width: 80px; height: 80px;
        font-size: 28px; font-weight: 600;
        display: flex; align-items: center; justify-content: center;
        border: 4px solid rgba(255,255,255,0.4);
        background: rgba(255,255,255,0.2);
        color: #fff;
    }
    .stat-icon-wrap {
        width: 44px; height: 44px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .stat-icon-wrap.amber  { background: rgba(239,159,39,0.12); }
    .stat-icon-wrap.blue   { background: rgba(55,138,221,0.12); }
    .stat-icon-wrap.green  { background: rgba(99,153,34,0.12); }

    .btn-orange {
        background: #EF9F27;
        color: #fff;
        border: none;
    }
    .btn-orange:hover {
        background: #4ba600;
        color: #fff;
    }
    .btn-outline-orange {
        color: #4ba600;
        border-color: #EF9F27;
        background: transparent;
    }
    .btn-outline-orange:hover {
        background: rgba(239,159,39,0.1);
        color: #4ba600;
        border-color: #4ba600;
    }
    .info-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #888780;
        margin-bottom: 4px;
    }
    .info-value {
        font-size: 14px;
        font-weight: 500;
        color: #1a1a1a;
    }
    .card { border: 0.5px solid var(--tblr-border-color, #e6e7e9); }
    .card-header { border-bottom: 0.5px solid var(--tblr-border-color, #e6e7e9); }
    .form-section-title {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--tblr-border-color, #e6e7e9);
    }
    .badge-active { background: rgba(99,153,34,0.12); color: #3B6D11; }
    .badge-leave { background: rgba(239,159,39,0.15); color: #854F0B; }
    .badge-inactive { background: rgba(136,135,128,0.12); color: #5F5E5A; }
</style>
@endpush

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">My Profile</h2>
                <div class="text-muted mt-1">
                    <span>Manage your personal information and account settings</span>
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <button type="submit" form="profileForm" class="btn btn-orange">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M5 12l5 5l10 -10"/>
                    </svg>
                    Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        {{-- ============================================================ --}}
        {{-- PROFILE HERO --}}
        {{-- ============================================================ --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="profile-hero p-4">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            @php
                                $avatarPath = Auth::user()->photo ? asset('storage/profile/' . Auth::user()->photo) : null;
                                $initials = strtoupper(substr($employee->first_name,0,1) . substr($employee->last_name,0,1));
                            @endphp
                            @if($avatarPath)
                                <span class="avatar avatar-xl avatar-rounded avatar-profile" style="background-image:url('{{ $avatarPath }}');background-size:cover;background-position:center;"></span>
                            @else
                                <span class="avatar avatar-xl avatar-rounded avatar-profile">{{ $initials }}</span>
                            @endif
                        </div>
                        <div class="col">
                            <h2 class="mb-1 text-white fw-bold">{{ $employee->full_name }}</h2>
                            <p class="mb-0" style="color:rgba(255,255,255,0.75); font-size:14px;">
                                {{ $employee->position->title ?? 'Employee' }}
                                &nbsp;·&nbsp;
                                {{ $employee->department->name ?? ($employee->branch->name ?? 'Company') }}
                            </p>
                            <div class="mt-2">
                                <span class="badge bg-white text-dark fw-medium">{{ $employee->employee_code }}</span>
                                @if($employee->employment_status == 'active')
                                    <span class="badge badge-active">Active</span>
                                @elseif($employee->employment_status == 'on_leave')
                                    <span class="badge badge-leave">On Leave</span>
                                @else
                                    <span class="badge badge-inactive">{{ ucfirst($employee->employment_status) }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-auto d-none d-md-block">
                            <div class="text-end" style="color:rgba(255,255,255,0.8);">
                                <div class="small">Hire Date</div>
                                <div class="fw-medium">{{ $employee->hire_date->format('d M Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- ============================================================ --}}
            {{-- LEFT COLUMN: Employment & Bank Details --}}
            {{-- ============================================================ --}}
            <div class="col-lg-4">

                {{-- Employment Details Card --}}
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <lord-icon src="https://cdn.lordicon.com/slduhdil.json" trigger="hover" colors="primary:#4ba600" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                            Employment Details
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="info-label">Employee Code</div>
                                <div class="info-value">{{ $employee->employee_code }}</div>
                            </div>
                            <div class="col-6">
                                <div class="info-label">Hire Date</div>
                                <div class="info-value">{{ $employee->hire_date->format('d/m/Y') }}</div>
                            </div>
                            <div class="col-6">
                                <div class="info-label">Branch</div>
                                <div class="info-value">{{ $employee->branch->name ?? 'N/A' }}</div>
                            </div>
                            <div class="col-6">
                                <div class="info-label">Department</div>
                                <div class="info-value">{{ $employee->department->name ?? 'N/A' }}</div>
                            </div>
                            <div class="col-6">
                                <div class="info-label">Position</div>
                                <div class="info-value">{{ $employee->position->title ?? 'N/A' }}</div>
                            </div>
                            <div class="col-6">
                                <div class="info-label">Status</div>
                                <div class="info-value">
                                    @if($employee->employment_status == 'active')
                                        <span class="badge badge-active">Active</span>
                                    @elseif($employee->employment_status == 'on_leave')
                                        <span class="badge badge-leave">On Leave</span>
                                    @else
                                        <span class="badge badge-inactive">{{ ucfirst($employee->employment_status) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bank Details Card --}}
                @if($employee->bankDetails->isNotEmpty())
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <lord-icon src="https://cdn.lordicon.com/hnzvpwtz.json" trigger="hover" colors="primary:#4ba600" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                            Bank Details
                        </h3>
                    </div>
                    <div class="card-body">
                        @foreach($employee->bankDetails as $bank)
                            <div class="mb-3 {{ !$loop->last ? 'pb-3 border-bottom' : '' }}">
                                <div class="info-label">Bank Name</div>
                                <div class="info-value mb-2">{{ $bank->bank_name }}</div>
                                <div class="info-label">Account Name</div>
                                <div class="info-value mb-2">{{ $bank->account_name }}</div>
                                <div class="info-label">Account Number</div>
                                <div class="info-value font-monospace">{{ $bank->account_number }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Account Info Card --}}
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <lord-icon src="https://cdn.lordicon.com/dxjqoygy.json" trigger="hover" colors="primary:#4ba600" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                            Account Information
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="info-label">Username</div>
                            <div class="info-value">{{ Auth::user()->username }}</div>
                        </div>
                        <div class="mb-3">
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ Auth::user()->email }}</div>
                        </div>
                        <button type="button" class="btn btn-outline-orange w-100" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 17l0 -4"/><path d="M10 17l4 0"/><path d="M12 12l0 -9"/><path d="M7 18a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M17 18a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M19 12l-2 0l-2 3l-2 -3l-2 0"/>
                            </svg>
                            Change Password
                        </button>
                    </div>
                </div>

            </div>

            {{-- ============================================================ --}}
            {{-- RIGHT COLUMN: Editable Forms --}}
            {{-- ============================================================ --}}
            <div class="col-lg-8">
                <form id="profileForm" action="{{ route('portal.profile.update') }}" method="POST">
                    @csrf

                    {{-- Personal Information Card --}}
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <lord-icon src="https://cdn.lordicon.com/dxjqoygy.json" trigger="hover" colors="primary:#4ba600" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                                Personal Information
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="form-section-title">Basic Details</div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-control" value="{{ $employee->first_name }}" disabled>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" value="{{ $employee->last_name }}" disabled>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" value="{{ $employee->email ?? 'Not provided' }}" disabled>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" name="phone" value="{{ old('phone', $employee->phone) }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gender</label>
                                    <input type="text" class="form-control" value="{{ ucfirst($employee->gender ?? 'Not specified') }}" disabled>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="text" class="form-control" value="{{ $employee->date_of_birth ? $employee->date_of_birth->format('d/m/Y') : 'Not specified' }}" disabled>
                                </div>
                            </div>

                            <div class="form-section-title mt-4">Address</div>
                            @php
                                $address = $employee->addresses->where('type', 'residential')->first();
                            @endphp
                            <div class="mb-3">
                                <label class="form-label">Residential Address</label>
                                <textarea class="form-control" name="address" rows="3" placeholder="Enter your residential address...">{{ old('address', $address->address ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Emergency Contact Card --}}
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <lord-icon src="https://cdn.lordicon.com/kiqyrejq.json" trigger="hover" colors="primary:#4ba600" style="width:18px;height:18px;margin-right:6px;"></lord-icon>
                                Emergency Contact
                            </h3>
                        </div>
                        <div class="card-body">
                            @php
                                $emergency = $employee->contacts->where('type', 'emergency')->first();
                            @endphp
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Contact Name</label>
                                    <input type="text" class="form-control" name="emergency_contact_name" value="{{ old('emergency_contact_name', $emergency->name ?? '') }}" placeholder="Full name">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Contact Phone</label>
                                    <input type="text" class="form-control" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $emergency->value ?? '') }}" placeholder="Phone number">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Mobile Save Button (visible only on small screens) --}}
                    <div class="d-lg-none mb-4">
                        <button type="submit" class="btn btn-orange w-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 12l5 5l10 -10"/>
                            </svg>
                            Save Changes
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>{{-- /.container-xl --}}
</div>{{-- /.page-body --}}

{{-- Change Password Modal --}}
<div class="modal modal-blur fade" id="changePasswordModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('portal.profile.password') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Current Password</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" name="current_password" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">New Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Confirm New Password</label>
                        <input type="password" class="form-control" name="password_confirmation" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-orange ms-auto">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
