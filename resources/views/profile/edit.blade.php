{{-- resources/views/profile/edit.blade.php --}}
@extends('layouts.tabler')
@section('title', 'Edit Profile')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center mb-3">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Account Settings') }}
                </h2>
                <div class="text-muted mt-1">
                    {{ __('Manage your profile and company information') }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-3">
                @include('profile.component.menu')
            </div>

            <div class="col-lg-9">
                @include('partials.session')

                {{-- Company Information Card --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 21h18" />
                                <path d="M5 21v-14a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v14" />
                                <path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4" />
                                <line x1="9" y1="7" x2="9" y2="7.01" />
                                <line x1="15" y1="7" x2="15" y2="7.01" />
                                <line x1="9" y1="11" x2="9" y2="11.01" />
                                <line x1="15" y1="11" x2="15" y2="11.01" />
                                <line x1="9" y1="15" x2="9" y2="15.01" />
                                <line x1="15" y1="15" x2="15" y2="15.01" />
                            </svg>
                            {{ __('Company Information') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('profile.account.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('patch')
                            <div class="row">
                                {{-- Company Logo --}}
                                                            {{-- Company Logo Section --}}
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h3 class="card-title">{{ __('Company Logo') }}</h3>
                                        <div class="text-center mb-3">
                                            <img class="img-account-profile rounded-circle mb-2"
                                                id="logo-preview"
                                                src="{{ $account->logo ? payflow_asset_url($account->logo, 'accounts/logos') : asset('assets/img/demo/light.svg') }}"
                                                alt="Company Logo"
                                                style="width: 200px; height: 200px; object-fit: cover;">
                                        </div>
                                        <div class="small font-italic text-muted mb-2 text-center">
                                            JPG or PNG no larger than 2 MB
                                        </div>
                                        <input type="file" id="logo" name="logo" accept="image/*"
                                            class="form-control @error('logo') is-invalid @enderror"
                                            onchange="previewImage('logo','logo-preview', 'navbar-logo');">
                                        @error('logo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>



                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label required">{{ __('Company Name') }}</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $account->name) }}" required readonly>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">{{ __('Registration Number') }}</label>
                                            <input type="text" class="form-control @error('registration_number') is-invalid @enderror"
                                                   name="registration_number" value="{{ old('registration_number', $account->registration_number) }}">
                                            @error('registration_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">{{ __('TIN Number') }}</label>
                                            <input type="text" class="form-control @error('tax_id') is-invalid @enderror"
                                                   name="tax_id" value="{{ old('tax_id', $account->tax_id) }}">
                                            @error('tax_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">{{ __('Company Email') }}</label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                   name="email" value="{{ old('email', $account->email) }}" placeholder="company@example.com">
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">{{ __('Phone Number') }}</label>
                                            <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                                   name="phone" value="{{ old('phone', $account->phone) }}" placeholder="+255 XXX XXX XXX">
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">{{ __('Address') }}</label>
                                            <textarea class="form-control @error('address') is-invalid @enderror"
                                                      name="address" rows="2">{{ old('address', $account->address) }}</textarea>
                                            @error('address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label required">{{ __('Region') }}</label>
                                            <select class="form-select @error('region') is-invalid @enderror" name="region" required>
                                                <option value="mainland" {{ old('region', $account->region) == 'mainland' ? 'selected' : '' }}>Mainland Tanzania</option>
                                                <option value="zanzibar" {{ old('region', $account->region) == 'zanzibar' ? 'selected' : '' }}>Zanzibar</option>
                                            </select>
                                            @error('region')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-footer mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 4v16h16" />
                                        <path d="M20 4l-8 8l-4 -4l-8 8" />
                                    </svg>
                                    {{ __('Update Company Information') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Portal Access Status Card --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <circle cx="9" cy="7" r="4" />
                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                            </svg>
                            {{ __('Employee Portal Access') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        @if($account->portal_enabled)
                            <div class="alert alert-success">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 12l5 5l10 -10" />
                                        </svg>
                                    </div>
                                    <div class="ms-2">
                                        <strong>{{ __('Portal Access: Enabled') }}</strong><br>
                                      <small>
                                        Your employees can have portal access to view payslips, apply for leave, and more.
                                        @if($account->portal_enabled_at)
                                            Enabled on {{ $account->portal_enabled_at->format('d M Y') }}
                                        @endif
                                    </small>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <div class="h3 mb-0">{{ $stats['portal_users'] ?? 0 }}</div>
                                            <div class="text-muted">Employees with portal access</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <div class="h3 mb-0">{{ $stats['total_employees'] - ($stats['portal_users'] ?? 0) }}</div>
                                            <div class="text-muted">Employees without access</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-secondary">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <circle cx="12" cy="12" r="9" />
                                            <line x1="12" y1="8" x2="12" y2="12" />
                                            <line x1="12" y1="16" x2="12.01" y2="16" />
                                        </svg>
                                    </div>
                                    <div class="ms-2">
                                        <strong>{{ __('Portal Access: Disabled') }}</strong><br>
                                        <small>Employee portal access is currently disabled for your account. Contact your administrator to enable this feature.</small>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Account Statistics Card --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 3v18h18" />
                                <path d="M18 17v-4" />
                                <path d="M12 17v-8" />
                                <path d="M6 17v-12" />
                            </svg>
                            {{ __('Account Statistics') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6 col-md-3">
                                <div class="card bg-primary-lt">
                                    <div class="card-body">
                                        <div class="h3 mb-0">{{ $stats['total_employees'] ?? 0 }}</div>
                                        <div class="text-muted">Total Employees</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="card bg-warning-lt">
                                    <div class="card-body">
                                        <div class="h3 mb-0">{{ $branch->name ?? 'N/A' }}</div>
                                        <div class="text-muted">Branch</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="card bg-success-lt">
                                    <div class="card-body">
                                        <div class="h3 mb-0">{{ $account->created_at->format('M Y') }}</div>
                                        <div class="text-muted">Member Since</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="card bg-warning-lt">
                                    <div class="card-body">
                                        <div class="h3 mb-0">{{ ucfirst($account->region) }}</div>
                                        <div class="text-muted">Region</div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Profile Information Card --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                <path d="M12 10m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                <path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" />
                            </svg>
                            {{ __('Profile Information') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('patch')
                            <div class="row">
                                {{-- Profile Photo Section --}}
                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <h3 class="card-title">{{ __('Your Photo') }}</h3>
                                                <div class="text-center mb-3">
                                                    <img class="img-account-profile rounded-circle mb-2"
                                                        id="image-preview"
                                                        src="{{ $user->photo ? payflow_asset_url($user->photo, 'profile') : asset('assets/img/demo/user-placeholder.svg') }}"
                                                        alt="Profile Photo"
                                                        style="width: 200px; height: 200px; object-fit: cover;" />
                                                </div>
                                                <div class="small font-italic text-muted mb-2 text-center">
                                                    JPG or PNG no larger than 2 MB
                                                </div>
                                                <input type="file" id="image" name="photo" accept="image/*"
                                                    class="form-control @error('photo') is-invalid @enderror"
                                                    onchange="previewImage('image','image-preview', 'user-avatar');">
                                                @error('photo')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label required">{{ __('Username') }}</label>
                                            <input type="text" class="form-control @error('username') is-invalid @enderror"
                                                   name="username" value="{{ old('username', $user->username) }}" required>
                                            @error('username')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label required">{{ __('Full Name') }}</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                                   name="name" value="{{ old('name', $user->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-3">
                                            <label class="form-label required">{{ __('Email Address') }}</label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                   name="email" value="{{ old('email', $user->email) }}" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-footer mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 4v16h16" />
                                        <path d="M20 4l-8 8l-4 -4l-8 8" />
                                    </svg>
                                    {{ __('Update Profile') }}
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

@push('page-scripts')
<script>
function previewImage(inputId, previewId, navbarId = null) {
    const input = document.getElementById(inputId);
    const file = input.files[0];

    if (file) {
        // Validate file size (2MB max)
        if (file.size > 2 * 1024 * 1024) {
            alert('File size must be less than 2MB');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            // Update form preview image
            const preview = document.getElementById(previewId);
            if (preview) {
                preview.src = e.target.result;
            }

            // Update navbar logo if uploading company logo
            if (navbarId === 'navbar-logo') {
                const navbarLogo = document.getElementById('navbar-logo');
                if (navbarLogo) {
                    navbarLogo.src = e.target.result;
                }
            }

            // Update user dropdown avatar if uploading profile photo
            if (navbarId === 'user-avatar') {
                const userAvatar = document.getElementById('user-avatar');
                if (userAvatar) {
                    // Remove initials text and set background image
                    userAvatar.textContent = '';
                    userAvatar.style.backgroundImage = `url('${e.target.result}')`;
                    userAvatar.style.backgroundSize = 'cover';
                    userAvatar.style.backgroundPosition = 'center';
                }
            }
        }
        reader.readAsDataURL(file);
    }
}
</script>

@endpush
