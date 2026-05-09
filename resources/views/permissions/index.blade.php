@extends('layouts.app')

@section('content')
<div class="container">
    <div class="page-title-box mb-4">
        <h2 class="fw-bold">Permission Manager</h2>
        <p class="text-muted">Add new system permissions directly from the panel.</p>
    </div>


    @if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
        <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
    </div>
    @endif

    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 rounded-4">
                <h5 class="fw-bold mb-3">Add New</h5>
                <form action="{{ route('permissions.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Permission Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. invoice-print" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill">Create Permission</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Name</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissions as $p)
                        <tr>
                            <td class="ps-4 fw-bold text-indigo">{{ $p->name }}</td>
                            <td class="text-end pe-4">
                                <form action="{{ route('permissions.destroy', $p->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger"
                                        onclick="return confirm('Are you sure you want to delete this permission? This action cannot be undone.')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3"> {{ $permissions->links() }} </div>
        </div>
    </div>
</div>
@endsection