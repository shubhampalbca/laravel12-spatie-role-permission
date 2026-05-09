@extends('layouts.app')

@section('content')
<div class="role-container">
    <div class="page-title-box mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Role Details</h2>
            <p class="text-muted small mb-0">Reviewing assigned permissions and configuration.</p>
        </div>
        <a class="btn btn-outline-secondary btn-sm px-4 rounded-pill fw-bold" href="{{ route('roles.index') }}">
            <i class="bi bi-arrow-left me-1"></i> Back to Fleet
        </a>
    </div>

    <div class="card-modern show-card border-0 shadow-sm">
        <div class="mb-5">
            <span class="role-title-label">System Role</span>
            <div class="role-name-display">
                <div class="role-icon">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                {{ $role->name }}
            </div>
        </div>

        <div>
            <h4 class="permission-section-title">
                <i class="bi bi-key-fill me-2"></i> Authorized Capabilities
            </h4>

            <div class="permission-cloud">
                @if(!empty($rolePermissions))
                @foreach($rolePermissions as $v)
                <div class="perm-badge">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ str_replace('-', ' ', $v->name) }}
                </div>
                @endforeach
                @else
                <div class="empty-state w-100 py-4 border rounded-4 text-center bg-light">
                    <i class="bi bi-exclamation-triangle me-2 text-warning"></i>
                    <span class="text-muted">No permissions assigned to this role yet.</span>
                </div>
                @endif
            </div>
        </div>

        <div class="mt-5 pt-4 border-top">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    <i class="bi bi-calendar3 me-1"></i>
                    Created: {{ $role->created_at->format('M d, Y') }}
                </div>

                @can('role-edit')
                <a href="{{ route('roles.edit', $role->id) }}" class="btn-edit-link">
                    <i class="bi bi-pencil-square me-2"></i> Modify Role
                </a>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection