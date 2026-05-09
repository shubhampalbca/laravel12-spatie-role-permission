@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="page-title-box mb-4">
            <div>
                <h2 class="fw-bold mb-0 text-dark">Edit User Profile</h2>
                <p class="text-muted small mb-0">Update information for <strong>{{ $user->name }}</strong></p>
            </div>
            <a class="btn btn-outline-secondary btn-sm px-4 rounded-pill fw-bold" href="{{ route('users.index') }}">
                <i class="bi bi-arrow-left me-1"></i> Back to List
            </a>
        </div>

        @if ($errors->any())
        <div class="alert alert-danger error-container shadow-sm mb-4 border-0 p-3">
            <div class="d-flex align-items-start">
                <i class="bi bi-exclamation-octagon-fill fs-4 me-3 text-danger"></i>
                <div>
                    <p class="fw-bold mb-1">Update failed:</p>
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <div class="card-form border-0 shadow-sm">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-12 mb-4">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="col-12 mb-2">
                        <div class="badge-info-custom shadow-sm mb-3">
                            <i class="bi bi-shield-lock-fill"></i> 
                            <span>Leave password fields blank if you don't want to change it.</span>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" autocomplete="new-password">
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm-password" class="form-control" placeholder="••••••••" autocomplete="new-password">
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label">Assigned Roles</label>
                        <p class="text-muted small mb-2">Select one or more roles for this user.</p>
                        <select name="roles[]" class="form-select" multiple style="min-height: 120px;">
                            @foreach ($roles as $value => $label)
                            <option value="{{ $value }}" {{ isset($userRole[$value]) ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12">
                        <hr class="my-4 opacity-25">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small italic">
                                <i class="bi bi-clock-history me-1"></i> Last updated: {{ $user->updated_at->diffForHumans() }}
                            </span>
                            <button type="submit" class="btn-update shadow-sm">
                                <i class="bi bi-arrow-repeat me-2"></i> Update User
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection