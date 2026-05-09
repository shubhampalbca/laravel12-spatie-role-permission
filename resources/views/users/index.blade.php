@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Users Management</h2>
            <p class="text-muted small mb-0">Manage your team members and their system permissions.</p>
        </div>
        <a class="btn btn-create shadow-sm px-4" href="{{ route('users.create') }}">
            <i class="bi bi-person-plus-fill me-2"></i> Create New User
        </a>
    </div>

    @if ($message = Session::get('success'))
    <div class="alert alert-success-custom shadow-sm mb-4 d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
        <div class="fw-semibold">{{ $message }}</div>
    </div>
    @endif

    <div class="table-card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table custom-table align-middle mb-0">
                <thead>
                    <tr>
                        <th width="80px" class="ps-4">ID</th>
                        <th>User Information</th>
                        <th>Assigned Roles</th>
                        <th width="180px" class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $key => $user)
                    <tr>
                        <td class="ps-4"><span class="text-muted fw-bold">#{{ ++$i }}</span></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle me-3">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="user-name">{{ $user->name }}</p>
                                    <span class="user-email">{{ $user->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            @forelse($user->getRoleNames() as $v)
                                <span class="role-badge">{{ $v }}</span>
                            @empty
                                <span class="text-muted small italic">No Role Assigned</span>
                            @endforelse
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a class="btn btn-light btn-action" href="{{ route('users.show',$user->id) }}" title="View Details">
                                    <i class="bi bi-eye text-primary"></i>
                                </a>
                                <a class="btn btn-light btn-action" href="{{ route('users.edit',$user->id) }}" title="Edit User">
                                    <i class="bi bi-pencil-square text-secondary"></i>
                                </a>
                                <form method="POST" action="{{ route('users.destroy', $user->id) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light btn-action" title="Delete User" onclick="return confirm('Delete user {{ $user->name }}?')">
                                        <i class="bi bi-trash3 text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">No users found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {!! $data->links('pagination::bootstrap-5') !!}
    </div>
</div>
@endsection