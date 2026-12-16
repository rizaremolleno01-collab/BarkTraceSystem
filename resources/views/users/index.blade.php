@extends('layouts.app')

@section('title', 'User Management | BarkTrace')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div><h1 class="h3 mb-1">User Management</h1><p class="text-muted mb-0">Manage registered accounts and access.</p></div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('users.archived') }}">Inactive Accounts</a>
        <a class="btn btn-primary" href="{{ route('users.create') }}">Add User</a>
    </div>
</div>
<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Active User Accounts</div>
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Username</th><th>Contact</th><th>Role</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->full_name }}</td>
                    <td>{{ $user->email ?: '—' }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->phone ?: '—' }}</td>
                    <td><span class="badge text-bg-{{ $user->isAdmin() ? 'danger' : 'secondary' }}">{{ $user->isAdmin() ? 'Admin' : 'User' }}</span></td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('users.edit', $user->userid) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('users.remove', $user->userid) }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-warning" type="submit">Deactivate</button>
                        </form>
                        <form class="d-inline" method="POST" action="{{ route('users.destroy', $user->userid) }}" data-confirm-message="Permanently delete this account?">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td class="text-center text-muted py-4" colspan="6">No active user accounts found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection
