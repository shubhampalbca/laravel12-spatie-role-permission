@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="page-title-box mb-4">
            <div>
                <h2 class="fw-bold mb-0 text-dark">Add New User</h2>
                <p class="text-muted small mb-0">Register a new team member and assign their permissions.</p>
            </div>
            <a class="btn btn-outline-secondary btn-sm px-4 rounded-pill fw-bold" href="{{ route('users.index') }}">
                <i class="bi bi-arrow-left me-1"></i> Back to List
            </a>
        </div>

        @if ($errors->any())
        <div class="alert alert-danger error-container shadow-sm mb-4 border-0 p-3">
            <div class="d-flex">
                <i class="bi bi-exclamation-octagon-fill fs-4 me-3 text-danger"></i>
                <div>
                    <p class="fw-bold mb-1">Please fix the following errors:</p>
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
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter Name" value="{{ old('name') }}" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter Email" value="{{ old('email') }}" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input  type="password"name="password"class="form-control"placeholder="**********"autocomplete="new-password"required>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label for="confirm-password" class="form-label">Confirm Password</label>
                        <input type="password"name="confirm-password"  class="form-control" placeholder="**********" autocomplete="new-password"required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label for="roles" class="form-label">Assign Roles</label>
                        <p class="text-muted small mb-2">Hold Ctrl (Cmd) to select multiple roles.</p>
                        <select name="roles[]" class="form-select shadow-none" multiple>
                            @foreach ($roles as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12">
                        <hr class="my-4 opacity-25">
                        <div class="d-flex justify-content-end align-items-center gap-3">
                            <button type="reset" class="btn btn-link text-muted text-decoration-none fw-semibold small">Clear Form</button>
                            <button type="submit" class="btn-save shadow-sm">
                                <i class="bi bi-person-plus-fill me-2"></i> Create User
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection