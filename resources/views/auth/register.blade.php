@extends('layouts.auth')

@section('content')
<form class="card card-md" action="{{ route('register') }}" method="POST" autocomplete="off">
    @csrf
    <div class="card-body">
        <h2 class="card-title text-center mb-4">
            PayFlow⚡ <br> Create Your Account
        </h2>
        <p class="text-center text-muted mb-4">
            Payroll made simple with Romansofts innovation
        </p>

        <!-- Username -->
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username"
                   class="form-control @error('username') is-invalid @enderror"
                   value="{{ old('username') }}"
                   placeholder="Enter username">
            @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Full Name -->
        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" name="name" id="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}"
                   placeholder="Enter Full Name">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" name="email" id="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}"
                   placeholder="Enter email">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Account Name -->
        <div class="mb-3">
            <label for="account_name" class="form-label">Company Name</label>
            <input id="account_name" type="text" name="account_name"
                class="form-control @error('account_name') is-invalid @enderror"
                value="{{ old('account_name') }}"
                placeholder="Enter Company Name" required>
            @error('account_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Branch Name -->
        <div class="mb-3">
            <label for="branch_name" class="form-label">Company Location</label>
            <input id="branch_name" type="text" name="branch_name"
                class="form-control @error('branch_name') is-invalid @enderror"
                value="{{ old('branch_name') }}"
                placeholder="Enter company location" required>
            @error('branch_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group input-group-flat">
                <input type="password" name="password" id="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Password" autocomplete="off">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <div class="input-group input-group-flat">
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="form-control"
                       placeholder="Password Confirmation" autocomplete="off">
            </div>
        </div>

        <!-- Terms -->
        <div class="mb-3">
            <label class="form-check">
                <input type="checkbox" name="terms-of-service" id="terms-of-service"
                       class="form-check-input @error('terms-of-service') is-invalid @enderror">
                <span class="form-check-label">
                    Agree to the <a href="{{ route('index.route') }}" tabindex="-1">terms and policy</a>.
                </span>
            </label>
        </div>

        <!-- Submit -->
        <div class="form-footer">
            <button type="submit" class="btn btn-primary w-100">
                Create PayFlow Account
            </button>
        </div>
    </div>
</form>

<div class="text-center text-secondary mt-3">
    Already have account? <a href="{{ route('login') }}">Sign in</a>
</div>

<div class="text-center text-secondary mt-3">
    Powered by <strong>Romansofts</strong> • Payroll made simple ⚡
</div>
@endsection
