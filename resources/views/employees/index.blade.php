@extends('layouts.app')

@section('title', 'Employee Directory | BarkTrace')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
        <p class="text-success small text-uppercase fw-semibold mb-1">People & access</p>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <h1 class="h2 mb-0">Employee Directory</h1>
            <span class="badge rounded-pill text-bg-danger">Admin only</span>
        </div>
        <p class="text-muted mb-0 mt-2">Manage institution employees and their account access.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('users.create') }}">
        <i class="fa-solid fa-user-plus me-2" aria-hidden="true"></i>Add employee
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4">
        <article class="card stat-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between gap-3">
                <div>
                    <p class="text-muted small mb-1">Total employees</p>
                    <div class="fs-2 fw-semibold">{{ $totalEmployees }}</div>
                </div>
                <i class="fa-solid fa-users fs-3 text-primary" aria-hidden="true"></i>
            </div>
        </article>
    </div>
    <div class="col-sm-6 col-xl-4">
        <article class="card stat-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between gap-3">
                <div>
                    <p class="text-muted small mb-1">Active employees</p>
                    <div class="fs-2 fw-semibold">{{ $activeEmployees }}</div>
                </div>
                <i class="fa-solid fa-user-check fs-3 text-success" aria-hidden="true"></i>
            </div>
        </article>
    </div>
    <div class="col-sm-6 col-xl-4">
        <article class="card stat-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between gap-3">
                <div>
                    <p class="text-muted small mb-1">Inactive employees</p>
                    <div class="fs-2 fw-semibold">{{ $inactiveEmployees }}</div>
                </div>
                <i class="fa-solid fa-user-slash fs-3 text-danger" aria-hidden="true"></i>
            </div>
        </article>
    </div>
</div>

<section class="card shadow-sm mb-4" aria-labelledby="employee-filters-heading">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="h6 fw-bold mb-1" id="employee-filters-heading">Find employees</h2>
                <p class="text-muted small mb-0">Search by name, employee ID, username, or department.</p>
            </div>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('employees.index') }}">
                <i class="fa-solid fa-arrow-rotate-left me-1" aria-hidden="true"></i>Reset filters
            </a>
        </div>
        <form action="{{ route('employees.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-lg-5">
                <label class="form-label" for="employee-search">Search directory</label>
                <div class="input-group">
                    <input
                        class="form-control"
                        id="employee-search"
                        type="search"
                        name="search"
                        placeholder="Name, ID, or username"
                        value="{{ request('search') }}"
                    >
                    <button class="btn btn-outline-primary" type="submit" aria-label="Search employees">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <label class="form-label" for="department-filter">Department</label>
                <select class="form-select" id="department-filter" name="department_id" onchange="this.form.submit()">
                    <option value="">All departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" @selected(request('department_id') == $dept->id)>
                            {{ $dept->department_id }} · {{ $dept->college }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <label class="form-label" for="status-filter">Account status</label>
                <select class="form-select" id="status-filter" name="status" onchange="this.form.submit()">
                    <option value="">All statuses</option>
                    <option value="1" @selected(request('status') === '1')>Active</option>
                    <option value="0" @selected(request('status') === '0')>Inactive</option>
                </select>
            </div>
            <div class="col-12 col-lg-1 d-grid">
                <button class="btn btn-primary" type="submit" aria-label="Apply search and filters">
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </div>
        </form>
    </div>
</section>

<section class="card shadow-sm" aria-labelledby="employee-directory-heading">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h2 class="h6 fw-bold mb-1" id="employee-directory-heading">
                <i class="fa-solid fa-address-book text-primary me-2" aria-hidden="true"></i>Employee directory
            </h2>
            <p class="text-muted small mb-0">Review employee profiles and account status.</p>
        </div>
        <span class="badge rounded-pill text-bg-light border text-dark">{{ $employees->count() }} listed</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">Employee ID</th>
                    <th scope="col">Full name</th>
                    <th scope="col">Username</th>
                    <th scope="col">Department / college</th>
                    <th scope="col">Status</th>
                    <th scope="col">Date added</th>
                    <th class="text-end" scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                    <tr>
                        <td>
                            <span class="badge rounded-pill text-bg-light border text-dark">
                                {{ $emp->studentEmployee->student_id ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="fw-semibold">
                            @if($emp->studentEmployee)
                                {{ $emp->studentEmployee->last_name }}, {{ $emp->studentEmployee->name }} {{ $emp->studentEmployee->middlename ?? '' }}
                            @else
                                <span class="text-muted fst-italic">No profile linked</span>
                            @endif
                        </td>
                        <td><code>{{ $emp->username }}</code></td>
                        <td>
                            @if($emp->studentEmployee && $emp->studentEmployee->department)
                                <span class="badge rounded-pill text-bg-light border text-dark">{{ $emp->studentEmployee->department->department_id }}</span>
                                <small class="d-block text-muted mt-1">{{ $emp->studentEmployee->department->college }}</small>
                            @else
                                <span class="text-muted">Not assigned</span>
                            @endif
                        </td>
                        <td>
                            @if($emp->status == 1)
                                <span class="badge rounded-pill text-bg-success"><i class="fa-solid fa-circle-check me-1" aria-hidden="true"></i>Active</span>
                            @else
                                <span class="badge rounded-pill text-bg-danger"><i class="fa-solid fa-circle-minus me-1" aria-hidden="true"></i>Inactive</span>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $emp->created_at?->format('M d, Y') ?? 'N/A' }}</td>
                        <td>
                            <div class="d-flex justify-content-end flex-wrap gap-2">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('users.edit', $emp->userid) }}">
                                    <i class="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i>Edit
                                </a>
                                @if($emp->status == 1)
                                    <form action="{{ route('users.remove', $emp->userid) }}" method="POST" data-confirm-message="Deactivate {{ $emp->username }}? This will block their login access.">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger" type="submit">
                                            <i class="fa-solid fa-user-slash me-1" aria-hidden="true"></i>Deactivate
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('users.restore', $emp->userid) }}" method="POST" data-confirm-message="Restore {{ $emp->username }} and allow them to log in again?">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-success" type="submit">
                                            <i class="fa-solid fa-rotate-left me-1" aria-hidden="true"></i>Restore
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="py-5 text-center" colspan="7">
                            <i class="fa-solid fa-user-group fs-2 text-primary mb-3" aria-hidden="true"></i>
                            <p class="fw-semibold mb-1">No employees found</p>
                            <p class="text-muted small mb-0">Try changing your search or filters.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
