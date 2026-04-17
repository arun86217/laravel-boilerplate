@extends('layouts.app')

@section('title', 'Forgot Password - ' . config('app.name'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm mt-5">
            <div class="card-header bg-dark text-white">
                <h3 class="mb-0">Forgot Password</h3>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">
                    Enter your email address and we will send you a password reset link.
                </p>

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email"
                               value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-dark w-100 mb-3">
                        Send Reset Link
                    </button>
                </form>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="small">Back to Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
