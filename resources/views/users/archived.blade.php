@extends('layouts.app')

@section('title', 'Inactive Users | BarkTrace')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Inactive User Accounts</h1>
    <a class="btn btn-outline-secondary" href="{{ route('users.index') }}">Back to active users</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Username</th><th>Role</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->full_name }}</td><td>{{ $user->email ?: '—' }}</td><td>{{ $user->username }}</td>
                    <td>{{ $user->isAdmin() ? 'Admin' : 'User' }}</td>
                    <td><form method="POST" action="{{ route('users.restore', $user->userid) }}">@csrf<button class="btn btn-sm btn-outline-success" type="submit">Activate</button></form></td>
                </tr>
            @empty
                <tr><td class="text-center text-muted py-4" colspan="5">No inactive accounts.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection
