@extends('layouts.frontend')

@section('title', 'Register - Pure Ayurveda')

@section('content')
<div class="container py-5" style="margin-top: 120px; margin-bottom: 50px;">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-3" style="background-color: #F6F1ED; border: 1px solid #E4D4CF !important;">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <img src="{{ asset('assets/images/Logo.png') }}" alt="Logo" class="mb-3" style="max-height: 50px;">
                        <h3 class="fw-bold" style="color: #222222;">Create Account</h3>
                        <p class="text-muted small">Register to start your Ayurvedic wellness journey</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">{{ __('Full Name') }}</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus style="background-color: white; border: 1px solid #E4D4CF; border-radius: 4px; padding: 10px;">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">{{ __('Email Address') }}</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" style="background-color: white; border: 1px solid #E4D4CF; border-radius: 4px; padding: 10px;">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">{{ __('Password') }}</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" style="background-color: white; border: 1px solid #E4D4CF; border-radius: 4px; padding: 10px;">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="form-label fw-semibold">{{ __('Confirm Password') }}</label>
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" style="background-color: white; border: 1px solid #E4D4CF; border-radius: 4px; padding: 10px;">
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="ayur-btn w-100 text-center" style="border: none; padding: 12px; border-radius: 4px; font-weight: 600;">
                                {{ __('Register') }}
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted small mb-0">Already have an account? 
                            <a href="{{ route('login') }}" style="color: #CD8973; font-weight: 600; text-decoration: none;">Login here</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
