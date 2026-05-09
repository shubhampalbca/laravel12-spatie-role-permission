@extends('layouts.app')

@section('content')
<div class="role-container">
    <div class="page-title-box mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Role Management</h2>
            <p class="text-muted small mb-0">Manage and assign system access levels.</p>
        </div>
        @can('role-create')
        <a class="btn-create-new text-decoration-none shadow-sm" href="{{ route('roles.create') }}">
            <i class="bi bi-plus-lg me-2"></i> Create New Role
        </a>
        @endcan
    </div>

    @if ($message = Session::get('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center p-3">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
        <div class="fw-semibold">{{ $message }}</div>
    </div>
    @endif

    <div class="card-modern border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-modern align-middle mb-0">
                <thead>
                    <tr>
                        <th width="80px" class="text-center">ID</th>
                        <th>Role Name</th>
                        <th width="200px" class="text-center">Operations</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $key => $role)
                    <tr>
                        <td class="text-center text-muted fw-bold">#{{ ++$i }}</td>
                        <td>
                            <span class="role-badge">{{ $role->name }}</span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center">
                                <a class="btn-action btn-show" href="{{ route('roles.show', $role->id) }}" title="View Details">
                                    <i class="bi bi-eye-fill"></i>
                                </a>

                                @can('role-edit')
                                <a class="btn-action btn-edit" href="{{ route('roles.edit', $role->id) }}" title="Edit Role">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                @endcan

                                @can('role-delete')
                                <form method="POST" action="{{ route('roles.destroy', $role->id) }}" class="d-inline" onsubmit="return confirm('Delete this role?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Delete Role">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-5 text-muted">
                            <i class="bi bi-shield-slash d-block fs-1 mb-2 opacity-25"></i>
                            No roles defined yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper border-top">
            {!! $roles->links('pagination::bootstrap-5') !!}
        </div>
    </div>
</div>
@endsection