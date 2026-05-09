@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="page-title-box mb-4">
            <div>
                <h2 class="fw-bold mb-0 text-dark">User Profile</h2>
                <p class="text-muted small mb-0">Viewing account information and permissions.</p>
            </div>
            <a class="btn btn-outline-secondary btn-sm px-4 rounded-pill fw-bold" href="{{ route('users.index') }}">
                <i class="bi bi-arrow-left me-1"></i> Back to List
            </a>
        </div>

        <div class="profile-card border-0 shadow-sm">
            <div class="d-flex flex-column align-items-center text-center mb-4">
                <div class="profile-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h3 class="fw-bold mb-1 text-dark">{{ $user->name }}</h3>
                <span class="text-muted fw-medium">{{ $user->email }}</span>
            </div>

            <hr class="my-4 opacity-25">

            <div class="row px-md-4">
                <div class="col-md-6">
                    <p class="detail-label">Full Name</p>
                    <p class="detail-value">{{ $user->name }}</p>
                </div>
                <div class="col-md-6">
                    <p class="detail-label">Email Address</p>
                    <p class="detail-value text-break">{{ $user->email }}</p>
                </div>
                <div class="col-md-12">
                    <p class="detail-label">Assigned Roles</p>
                    <div class="d-flex flex-wrap gap-2 mt-1">
                        @forelse($user->getRoleNames() as $v)
                            <span class="role-badge shadow-sm">
                                <i class="bi bi-shield-check me-1"></i> {{ $v }}
                            </span>
                        @empty
                            <span class="text-muted small italic">No roles assigned to this user.</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="mt-5 text-center">
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-edit-profile shadow-sm">
                    <i class="bi bi-pencil-square me-2"></i> Edit Account Details
                </a>
            </div>
        </div>

        <div class="text-center mt-4 pb-4">
            <p class="text-muted small">
                <i class="bi bi-info-circle me-1"></i>
                Account created on <strong>{{ $user->created_at->format('M d, Y') }}</strong> 
                • Last updated <strong>{{ $user->updated_at->diffForHumans() }}</strong>
            </p>
        </div>
    </div>
</div>
@endsection