@extends('layouts.app')

@section('content')
<div class="role-container">
    <div class="page-title-box mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Edit Role: <span class="accent-title">{{ $role->name }}</span></h2>
            <p class="text-muted small mb-0">Update role name and refine access permissions.</p>
        </div>
        <a class="btn btn-outline-secondary btn-sm px-4 rounded-pill fw-bold" href="{{ route('roles.index') }}">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @if (count($errors) > 0)
        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4 p-3">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li><i class="bi bi-x-circle me-1"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card-modern border-0 shadow-sm">
        <form method="POST" action="{{ route('roles.update', $role->id) }}">
            @csrf
            @method('PUT')
            
            <div class="mb-2">
                <label class="form-label-modern">Role Identity</label>
                <input type="text" name="name" value="{{ old('name', $role->name) }}" class="form-control input-modern" required>
            </div>

            <div class="section-divider"></div>

            <div>
                <label class="form-label-modern">Refine Permissions</label>
                <p class="text-muted small mb-4">Check or uncheck the capabilities for this role.</p>
                
                <div class="permission-grid">
                    @foreach($permission as $value)
                        @php
                            $isChecked = in_array($value->id, $rolePermissions);
                        @endphp
                        <label class="permission-card {{ $isChecked ? 'active' : '' }}">
                            <input type="checkbox" 
                                   name="permission[{{$value->id}}]" 
                                   value="{{$value->id}}" 
                                   class="custom-check" 
                                   {{ $isChecked ? 'checked' : '' }}>
                            <span class="perm-name">{{ str_replace('-', ' ', $value->name) }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="mt-5 pt-3 text-end">
                <button type="submit" class="btn-update-role">
                    <i class="bi bi-check-circle-fill me-2"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Pure JS for active state toggle
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('.custom-check');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const card = this.closest('.permission-card');
                if(this.checked) {
                    card.classList.add('active');
                } else {
                    card.classList.remove('active');
                }
            });
        });
    });
</script>
@endsection