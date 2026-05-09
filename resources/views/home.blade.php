@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    body {
        background-color: #f8fafc;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .dashboard-container {
        padding-top: 2.5rem;
        padding-bottom: 4rem;
    }

    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        border-radius: 24px;
        padding: 3rem;
        color: white;
        margin-bottom: 2.5rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::after {
        content: '';
        position: absolute;
        right: -30px;
        top: -30px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    /* Bento Stat Cards */
    .stat-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 1.75rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        border-color: #8b5cf6;
    }

    .icon-box {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.25rem;
        font-size: 1.5rem;
    }

    .status-badge {
        background: rgba(34, 197, 94, 0.15);
        color: #16a34a;
        padding: 0.5rem 1rem;
        border-radius: 99px;
        font-size: 0.8rem;
        font-weight: 700;
        border: 1px solid rgba(34, 197, 94, 0.2);
    }

    .btn-action {
        border-radius: 12px;
        font-weight: 700;
        padding: 0.75rem 1.2rem;
        transition: all 0.2s;
        margin-top: auto; /* Push button to bottom */
    }

    .role-indicator {
        background: #f1f5f9;
        color: #475569;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.05em;
    }
</style>

<div class="container dashboard-container">
    <div class="row">
        <div class="col-12 text-end mb-3">
            <span class="text-muted small fw-600">
                <i class="bi bi-calendar3 me-1"></i> {{ date('D, M d, Y') }}
            </span>
        </div>
        <div class="col-12">
            <div class="welcome-banner">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="display-6 fw-bold mb-2">Hello, {{ Auth::user()->name }}! 👋</h1>
                        <p class="lead opacity-75 mb-0">Manage your application's security and users from one central hub.</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-4 mt-md-0">
                        <span class="status-badge">
                            <i class="bi bi-shield-fill-check me-1"></i> System Secured
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="icon-box bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h5 class="fw-bold text-dark">User Directory</h5>
                <p class="text-muted small">Add, edit, or remove team members and control their login status.</p>
                <a href="{{ route('users.index') }}" class="btn btn-outline-primary btn-sm btn-action">
                    Launch Users <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="icon-box" style="color: #8b5cf6; background: rgba(139, 92, 246, 0.1);">
                    <i class="bi bi-lock-fill"></i>
                </div>
                <h5 class="fw-bold text-dark">Access Control</h5>
                <p class="text-muted small">Define granular permissions and security roles for different staff levels.</p>
                <a href="{{ route('roles.index') }}" class="btn btn-outline-dark btn-sm btn-action">
                    Configure Roles <i class="bi bi-gear-fill ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card border-success border-opacity-10">
                <div class="icon-box bg-success bg-opacity-10 text-success">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <h5 class="fw-bold text-dark">Active Session</h5>
                <div class="mb-3 mt-2">
                    <label class="text-muted small d-block mb-1">Assigned Role:</label>
                    @if(!empty(Auth::user()->getRoleNames()))
                        @foreach(Auth::user()->getRoleNames() as $v)
                            <span class="badge role-indicator rounded-pill px-3 py-2">{{ $v }}</span>
                        @endforeach
                    @endif
                </div>
                <p class="text-muted small mb-3">Your connection is encrypted and all actions are logged.</p>
                <div class="progress mb-2" style="height: 6px; border-radius: 10px;">
                    <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%"></div>
                </div>
                <span class="text-success small fw-bold"><i class="bi bi-check2-all"></i> Session Encrypted</span>
            </div>
        </div>
    </div>
</div>
@endsection