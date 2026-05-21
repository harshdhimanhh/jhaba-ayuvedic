@extends('layouts.frontend')

@section('title', 'Login - Pure Ayurveda')

@section('content')
    <div class="container py-5" style="margin-top: 120px; margin-bottom: 50px;">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg border-0 rounded-3"
                    style="background-color: #F6F1ED; border: 1px solid #E4D4CF !important;">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <img src="{{ asset('assets/images/Logo.png') }}" alt="Logo" class="mb-3"
                                style="max-height: 50px;">
                            <h3 class="fw-bold" style="color: #222222;">Welcome Back</h3>
                            <p class="text-muted small">Sign in to manage your orders, wishlist, and profile</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    Email / Mobile Number
                                </label>

                                <input id="email" type="text"
                                    class="form-control @error('email') is-invalid @enderror" name="email"
                                    value="{{ old('email') }}" required autofocus
                                    placeholder="Enter Email or Mobile Number"
                                    style="background-color: white; border: 1px solid #E4D4CF; border-radius: 4px; padding: 10px;">

                                @error('email')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password"
                                    class="form-label text-md-end fw-semibold">{{ __('Password') }}</label>
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password" required
                                    autocomplete="current-password"
                                    style="background-color: white; border: 1px solid #E4D4CF; border-radius: 4px; padding: 10px;">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-4 d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                        {{ old('remember') ? 'checked' : '' }} style="border-color: #CD8973;">
                                    <label class="form-check-label text-muted small" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                                @if (Route::has('password.request'))
                                    <a class="small" href="{{ route('password.request') }}"
                                        style="color: #CD8973; text-decoration: none;">
                                        {{ __('Forgot Password?') }}
                                    </a>
                                @endif
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="ayur-btn w-100 text-center"
                                    style="border: none; padding: 12px; border-radius: 4px; font-weight: 600;">
                                    {{ __('Login') }}
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="text-muted small mb-0">Don't have an account?
                                <a href="{{ route('register') }}"
                                    style="color: #CD8973; font-weight: 600; text-decoration: none;">Register here</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
