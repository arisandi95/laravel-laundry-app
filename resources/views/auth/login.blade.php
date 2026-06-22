@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    {{-- Loading Screen --}}
    <div id="login-loading" class="login-loading" aria-hidden="true">
        <div class="login-loading-spinner" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>

    {{-- Three.js WebGL Container --}}
    <div id="three-container" aria-hidden="true"></div>

    {{-- Login Card --}}
    <div class="login-page">
        <div class="login-card" role="main" aria-labelledby="login-heading">
            {{-- Card Header --}}
            <div class="login-card-header">
                <div class="login-logo" aria-hidden="true">
                    {{-- Laundry Machine Icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="20" rx="2"/>
                        <circle cx="12" cy="13" r="4"/>
                        <line x1="12" y1="9" x2="12" y2="9.01"/>
                        <line x1="8" y1="3" x2="8" y2="5"/>
                        <line x1="16" y1="3" x2="16" y2="5"/>
                        <circle cx="12" cy="13" r="1.5"/>
                    </svg>
                </div>
                <h1 id="login-heading" class="login-title">Welcome Back</h1>
                <p class="login-subtitle">Sign in to Laundry Manager</p>
            </div>

            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="error-alert" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Login Form --}}
            <form method="POST" action="{{ url('/login') }}" class="login-form" novalidate>
                @csrf

                {{-- Email Field --}}
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="M22 4L12 13L2 4"/>
                        </svg>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            class="form-input @error('email') error @enderror"
                            value="{{ old('email') }}"
                            placeholder="you@example.com"
                            required
                            autocomplete="email"
                            autofocus
                            aria-describedby="email-error"
                        />
                    </div>
                    @error('email')
                        <span id="email-error" class="sr-only" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Password Field --}}
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-input @error('password') error @enderror"
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                            aria-describedby="password-error"
                        />
                    </div>
                    @error('password')
                        <span id="password-error" class="sr-only" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Remember Me & Forgot Password --}}
                <div class="form-row">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} />
                        <span class="remember-me-label">Remember me</span>
                    </label>
                    <a href="{{ url('/password/reset') }}" class="forgot-password" tabindex="0">
                        Forgot password?
                    </a>
                </div>

                {{-- Submit Button --}}
                <button type="submit" class="btn-login">
                    <span class="btn-text">Sign In</span>
                </button>
            </form>

            {{-- Footer --}}
            <div class="login-footer">
                <p>
                    Don't have an account?
                    <a href="{{ url('/register') }}">Create one</a>
                </p>
                <p class="login-copyright">&copy; {{ date('Y') }} Laundry Manager. All rights reserved.</p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/login.js')
@endpush