@extends('layouts.app')

@section('title', 'My Profile | BarkTrace')

@section('content')
<h1 class="h3 mb-1">My Profile</h1>
<p class="text-muted mb-4">Update your personal information and password.</p>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="name">Full name</label><input class="form-control" id="name" name="name" value="{{ old('name', $user->name ?: $user->full_name) }}" required></div>
            <div class="col-md-6"><label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" value="{{ old('username', $user->username) }}" required></div>
            <div class="col-md-6"><label class="form-label" for="email">Email</label><input class="form-control" id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
            <div class="col-md-6"><label class="form-label" for="phone">Contact number</label><input class="form-control" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required></div>
            <div class="col-12"><label class="form-label" for="address">Address</label><textarea class="form-control" id="address" name="address" rows="3" required>{{ old('address', $user->address) }}</textarea></div>
            <div class="col-md-6"><label class="form-label" for="password">New password</label><input class="form-control" id="password" type="password" name="password" minlength="8" autocomplete="new-password"><div class="form-text">Leave blank to keep your password.</div></div>
            <div class="col-md-6"><label class="form-label" for="password_confirmation">Confirm new password</label><input class="form-control" id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password"></div>
        </div>
        <button class="btn btn-primary mt-4" type="submit">Save Profile</button>
    </form>
</div></div>
@endsection
