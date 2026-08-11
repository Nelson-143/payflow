@extends('layouts.auth')

@section('content')
    <form class="card card-md" action="{{ route('password.store') }}" method="POST" autocomplete="off">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="card-body">
            <h2 class="card-title text-center mb-4">
                PayFlow⚡ <br> Reset Your Password
            </h2>
            <p class="text-center text-muted mb-4">
                Secure access powered by Romansofts
            </p>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" name="email" id="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $request->email) }}"
                       placeholder="Enter email">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- New Password -->
            <div class="mb-3">
                <label for="password" class="form-label">New Password</label>
                <div class="input-group input-group-flat">
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="New password" autocomplete="off">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <div class="input-group input-group-flat">
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="form-control"
                           placeholder="Confirm new password" autocomplete="off">
                </div>
            </div>

            <!-- Submit -->
            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100">
                    Reset PayFlow Password
                </button>
            </div>
        </div>
    </form>

    <div class="text-center text-black mt-3">
    <div class="text-center text-black mt-3">
        Powered by <strong>Romansofts</strong> • Payroll made simple ⚡
    </div>
@endsection
