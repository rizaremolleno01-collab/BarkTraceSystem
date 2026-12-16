@extends('layouts.app')

@section('title', 'Add User | BarkTrace')

@section('content')
<h1 class="h3 mb-3">Add New User</h1>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="name">Full name</label><input class="form-control" id="name" name="name" value="{{ old('name') }}" required></div>
            <div class="col-md-6"><label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" value="{{ old('username') }}" required></div>
            <div class="col-md-6"><label class="form-label" for="email">Email</label><input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}"></div>
            <div class="col-md-6"><label class="form-label" for="phone">Contact number</label><input class="form-control" id="phone" name="phone" value="{{ old('phone') }}"></div>
            <div class="col-md-6"><label class="form-label" for="password">Password</label><input class="form-control" id="password" type="password" name="password" minlength="8" required></div>
            <div class="col-md-6">
                <label class="form-label" for="role">Role</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="user" @selected(old('role', 'user') === 'user')>User</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                </select>
            </div>
            <div class="col-12"><label class="form-label" for="address">Address</label><textarea class="form-control" id="address" name="address" rows="2">{{ old('address') }}</textarea></div>
        </div>
        <details class="mt-4">
            <summary>Optional student or employee directory information</summary>
            <div class="row g-3 mt-1">
                <div class="col-md-4"><label class="form-label" for="student_id">Student / Employee ID</label><input class="form-control" id="student_id" name="student_id" value="{{ old('student_id') }}"></div>
                <div class="col-md-4"><label class="form-label" for="last_name">Last name</label><input class="form-control" id="last_name" name="last_name" value="{{ old('last_name') }}"></div>
                <div class="col-md-4"><label class="form-label" for="middlename">Middle name</label><input class="form-control" id="middlename" name="middlename" value="{{ old('middlename') }}"></div>
                <div class="col-md-6">
                    <label class="form-label" for="department_id">Department / College</label>
                    <select class="form-select" id="department_id" name="department_id">
                        <option value="">Select department</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>[{{ $department->department_id }}] {{ $department->college }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </details>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary" type="submit">Create User</button>
            <a class="btn btn-outline-secondary" href="{{ route('users.index') }}">Cancel</a>
        </div>
    </form>
</div></div>
@endsection
