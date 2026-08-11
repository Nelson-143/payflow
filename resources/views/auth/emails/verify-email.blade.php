@extends('layouts.auth')

@section('content')
<div class="text-center">
    <div class="my-5">
        <p class="fs-h3 text-secondary">
            🚀 Thanks for signing up with <strong>PayFlow</strong>! <br>
            Before getting started, please verify your email address by clicking the link we just sent.
            If you didn’t receive the email, don’t worry — we’ll gladly send you another.
        </p>
    </div>
</div>

{{-- Display success or error messages --}}
@if (session('status') == 'verification-link-sent')
    <div class="alert alert-success" role="alert">
        ⚡ A new verification link has been sent to the email address you provided during registration.
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        {{ $errors->first() }}
    </div>
@endif

{{-- Resend verification email --}}
<form action="{{ route('verification.send') }}" method="POST" autocomplete="off">
    @csrf
    <button type="submit" class="btn btn-primary w-100">
        Resend Verification Email
    </button>
</form>

{{-- Log out button --}}
<form action="{{ route('logout') }}" method="POST" autocomplete="off" class="mt-4">
    @csrf
    <button type="submit" class="btn btn-secondary w-100">
        Log Out
    </button>
</form>

{{-- Footer --}}
<div class="text-center text-secondary mt-3">
    Powered by <strong>Romansofts</strong> • Payroll made simple ✨
</div>
@endsection
