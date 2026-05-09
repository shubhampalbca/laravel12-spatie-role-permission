@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    body {
        background-color: #f8fafc;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .auth-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .auth-card {
        background: #ffffff;
        width: 100%;
        max-width: 480px; /* Slightly wider for the registration flow */
        padding: 2.5rem;
        border-radius: 24px;
        box-shadow: 0 10px 40px -10px rgba(0,0,0,0.08);
        border: 1px solid #f1f5f9;
    }

    .brand-logo {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-bottom: 1.5rem;
    }

    .auth-header h2 {
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.025em;
        margin-bottom: 0.5rem;
    }

    .form-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.4rem;
    }

    .form-control {
        border-radius: 12px;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.08);
    }

    .btn-submit {
        background: #0f172a;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 0.85rem;
        font-weight: 600;
        width: 100%;
        margin-top: 1.5rem;
        transition: all 0.2s;
    }

    .btn-submit:hover {
        background: #1e293b;
        transform: translateY(-1px);
    }

    .footer-text {
        margin-top: 1.5rem;
        text-align: center;
        color: #64748b;
        font-size: 0.875rem;
    }

    .footer-text a {
        color: #6366f1;
        font-weight: 600;
        text-decoration: none;
    }

    nav { display: none !important; }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="brand-logo">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M20 8v6M23 11h-6"></path></svg>
        </div>
        
        <div class="auth-header">
            <h2>Create Account</h2>
            <p class="text-muted small mb-4">Start managing your Laravel 12 workspace today.</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">{{ __('Full Name') }}</label>
                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="John Doe">
                @error('name')
                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">{{ __('Email Address') }}</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="john@example.com">
                @error('email')
                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required placeholder="••••••••">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password-confirm" class="form-label">{{ __('Confirm') }}</label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required placeholder="••••••••">
                </div>
                @error('password')
                    <div class="col-12 mt-n2">
                        <span class="text-danger small"><strong>{{ $message }}</strong></span>
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn-submit">
                {{ __('Create Account') }}
            </button>
        </form>

        <div class="footer-text">
            Already have an account? <a href="{{ route('login') }}">Sign in instead</a>
        </div>
    </div>
</div>
@endsection