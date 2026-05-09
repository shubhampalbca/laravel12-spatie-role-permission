@extends('layouts.app')

@section('content')
<style>
    /* Full screen height without scroll */
    .login-wrapper {
        min-height: 90vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #ffffff;
    }

    /* Left Side: Aesthetic Image/Brand Area */
    .login-visual {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 24px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 40px;
        color: white;
        height: 600px;
    }

    /* Right Side: Form Area */
    .login-form-container {
        padding: 40px 60px;
    }

    .form-header h2 {
        font-weight: 800;
        letter-spacing: -1px;
        color: #1a202c;
    }

    .form-control {
        background-color: #f8fafc;
        border: 2px solid #f1f5f9;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        background-color: #fff;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .btn-login {
        background: #1a202c;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 12px;
        font-weight: 600;
        transition: transform 0.1s active;
    }

    .btn-login:hover {
        background: #2d3748;
        color: white;
    }

    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 20px 0;
        color: #cbd5e0;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #edf2f7;
    }

    .divider:not(:empty)::before {
        margin-right: .5em;
    }

    .divider:not(:empty)::after {
        margin-left: .5em;
    }

    /* Floating Labels Styling */
    .input-group-custom {
        position: relative;
        margin-bottom: 20px;
    }
</style>

<div class="login-wrapper">
    <div class="container">
        <div class="row g-0 align-items-center shadow-lg style-border" style="border-radius: 24px; overflow: hidden; background: #fff;">

            <div class="col-lg-6 d-none d-lg-block p-3">
                <div class="login-visual">
                    <h1 class="display-4 fw-bold mb-4">Laravel 12 User Roles and Permissions </h1>
                    <p class="lead opacity-75">Laravel 12 User Roles and Permissions</p>
                    <div class="mt-auto">
                        <span class="badge rounded-pill bg-white text-dark px-3 py-2">★ 4.9/5 Rating</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 login-form-container">
                <div class="form-header mb-5">
                    <h2>Sign in</h2>
                    <p class="text-muted">Enter your account details to continue.</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="input-group-custom">
                        <label class="small fw-bold text-muted mb-2">EMAIL ADDRESS</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                        @error('email')
                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="input-group-custom">
                        <div class="d-flex justify-content-between">
                            <label class="small fw-bold text-muted mb-2">PASSWORD</label>
                            @if (Route::has('password.request'))
                            <a class="small text-decoration-none fw-bold" href="{{ route('password.request') }}">Forgot?</a>
                            @endif
                        </div>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required placeholder="••••••••">
                    </div>

                    <div class="mb-4 form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Keep me logged in</label>
                    </div>

                    <button type="submit" class="btn btn-login w-100 mb-3">
                        Continue
                    </button>

                    <div class="divider">OR</div>

                    <div class="text-center">
                        <p class="text-muted small">New here? <a href="{{ route('register') }}" class="text-dark fw-bold text-decoration-none">Create an account</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection