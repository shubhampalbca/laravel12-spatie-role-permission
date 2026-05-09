@extends('layouts.app')

@section('content')
<div class="role-container">
    <div class="page-title-box mb-4">
        <div>
            <h2 class="fw-900 text-dark mb-1">Create New Role</h2>
            <p class="text-muted small mb-0">Define a set of permissions for your team members.</p>
        </div>
        <a class="btn btn-outline-secondary btn-sm px-4 rounded-pill fw-bold" href="{{ route('roles.index') }}">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @if (count($errors) > 0)
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4 p-3">
        <p class="fw-bold mb-2 small"><i class="bi bi-exclamation-octagon-fill me-2"></i> Whoops! Some input issues:</p>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="card-modern border-0 shadow-sm">
        <form method="POST" action="{{ route('roles.store') }}">
            @csrf

            <div class="mb-2">
                <label class="form-label-modern">Role Identity</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Create New Role" class="form-control input-modern" required>
            </div>

            <div class="section-divider"></div>

            <div>
                <label class="form-label-modern">Assign Permissions</label>
                <p class="text-muted small mb-4">Select the capabilities this role should have.</p>

                <div class="permission-grid">
                    @foreach($permission as $value)
                    <label class="permission-card">
                        <input type="checkbox" name="permission[{{$value->id}}]" value="{{$value->id}}" class="custom-check">
                        <span class="perm-name">{{ str_replace('-', ' ', $value->name) }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="mt-5 pt-3 text-end">
                <button type="submit" class="btn-save-role">
                    <i class="bi bi-shield-check me-2"></i> Create Role
                </button>
            </div>
        </form>
    </div>
</div>
@endsection