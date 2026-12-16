@extends('layouts.app')

@section('title', 'Admin Dashboard | BarkTrace')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <p class="text-success small text-uppercase fw-semibold mb-1">Welcome back, {{ auth()->user()->full_name }}</p>
        <h1 class="h3 mb-1">Admin Dashboard</h1>
        <p class="text-muted mb-0">Dog adoption system overview</p>
    </div>
    <a class="btn btn-primary" href="{{ route('dogs.create') }}">Add New Dog</a>
</div>
<div class="row g-3">
    @foreach([
        ['Total Dogs', $totalDogs, 'fa-dog'],
        ['Impounded Dogs', $impoundedDogs, 'fa-house-lock'],
        ['Available Dogs', $availableDogs, 'fa-heart'],
        ['Adopted Dogs', $adoptedDogs, 'fa-house'],
        ['Pending Adoption Requests', $pendingRequests, 'fa-file-circle-question'],
        ['Total Users', $totalUsers, 'fa-users'],
    ] as [$label, $count, $icon])
        <div class="col-sm-6 col-xl-4">
            <div class="card stat-card h-100 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">{{ $label }}</div>
                        <div class="fs-2 fw-semibold">{{ $count }}</div>
                    </div>
                    <i class="fa-solid {{ $icon }} fs-2 text-primary"></i>
                </div>
            </div>
        </div>
    @endforeach
</div>
<div class="card mt-4 shadow-sm">
    <div class="card-body d-flex flex-wrap gap-2">
        <a class="btn btn-outline-primary" href="{{ route('admin.reports') }}">Weekly / Monthly Reports</a>
        <a class="btn btn-outline-primary" href="{{ route('dogs.index') }}">Manage Dogs</a>
        <a class="btn btn-outline-primary" href="{{ route('impounds.index') }}">Impound Records</a>
        <a class="btn btn-outline-primary" href="{{ route('adoptions.admin.index') }}">Review Adoption Requests</a>
        <a class="btn btn-outline-primary" href="{{ route('users.index') }}">Manage Users</a>
    </div>
</div>
@endsection
