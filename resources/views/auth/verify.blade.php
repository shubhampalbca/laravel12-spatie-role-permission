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
        max-width: 500px;
        padding: 3rem 2.5rem;
        border-radius: 24px;
        box-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.08);
        border: 1px solid #f1f5f9;
        text-align: center;
    }

    .icon-container {
        width: 80px;
        height: 80px;
        background: rgba(99, 102, 241, 0.1);
        color: #6366f1;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
    }

    .auth-header h2 {
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.025em;
        margin-bottom: 1rem;
    }

    .instruction-text {
        color: #64748b;
        font-size: 1rem;
        line-height: 1.6;
        margin-bottom: 2rem;
    }

    .alert-custom {
        background-color: #ecfdf5;
        border: 1px solid #10b981;
        color: #065f46;
        border-radius: 12px;
        padding: 1rem;
        font-size: 0.875rem;
        margin-bottom: 2rem;
        font-weight: 500;
    }

    .btn-resend {
        background: #0f172a;
        color: white !important;
        border: none;
        border-radius: 12px;
        padding: 0.85rem 2rem;
        font-weight: 600;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-resend:hover {
        background: #1e293b;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1);
    }

    .secondary-link {
        color: #6366f1;
        font-weight: 600;
        text-decoration: none;
        background: none;
        border: none;
        padding: 0;
        font-size: 0.875rem;
    }

    .secondary-link:hover {
        text-decoration: underline;
    }

    nav {
        display: none !important;
    }
</style>

<div class="auth-wrapper">
    <div class="auth-card shadow-lg">
        <div class="icon-container">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
        </div>

        <div class="auth-header">
            <h2>Verify your email</h2>

            @if (session('resent'))
            <div class="alert-custom" role="alert">
                {{ __('A fresh verification link has been sent to your email address.') }}
            </div>
            @endif

            <p class="instruction-text">
                {{ __('We sent a verification link to your inbox. Please click the link to confirm your account and get started.') }}
            </p>
        </div>

        <div class="mb-4">
            <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <button type="submit" class="btn-resend">
                    {{ __('Resend Email') }}
                </button>
            </form>
        </div>

        <div class="mt-2">
            <p class="text-muted small">
                {{ __('Didn\'t receive it?') }}
                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="secondary-link ms-1">
                    {{ __('Try a different account') }}
                </a>
            </p>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>
</div>
@endsection