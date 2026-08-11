@extends('layouts.auth')

@section('content')
<form class="card card-md" action="{{ route('password.email') }}" method="post" autocomplete="off" novalidate>
    @csrf

    <div class="card-body">
        <h2 class="card-title text-center mb-4">
            PayFlow  <br> Forgot Password
        </h2>
        <p class="text-center text-muted mb-4">
            Secure payroll access powered by Romansofts
        </p>

        <p class="text-secondary mb-4">
            Enter your email address and we’ll send you a secure link to reset your password.
        </p>

        <!-- Email Input -->
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" name="email" id="email"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="Enter your email">
            @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="form-footer">
            <button type="submit" class="btn btn-primary w-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                     viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                     stroke-linecap="round" stroke-linejoin="round">
                     <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                     <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                     <path d="M3 7l9 6l9 -6" />
                </svg>
                Send Reset Link
            </button>
        </div>
    </div>
</form>

<!-- Footer -->
<div class="text-center text-secondary mt-3">
    Changed your mind? <a href="{{ route('login') }}">Back to Sign In</a>
</div>

<div class="text-center text-secondary mt-3">
    Powered by <strong>Romansofts</strong> • Payroll made simple 
</div>
@endsection
