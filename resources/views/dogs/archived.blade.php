@extends('layouts.app')

@section('title', 'Archived Dogs | BarkTrace')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Archived Dogs</h1>
    <a class="btn btn-outline-secondary" href="{{ route('dogs.index') }}">Back to Dog Management</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-light"><tr><th>Dog</th><th>Breed</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($inactiveDogs as $dog)
                <tr>
                    <td>{{ $dog->dog_name ?: 'Dog #'.$dog->id }}</td>
                    <td>{{ $dog->breed }}</td>
                    <td>{{ ucfirst($dog->dog_status) }}</td>
                    <td><form method="POST" action="{{ route('dogs.restore', $dog->id) }}">@csrf<button class="btn btn-sm btn-outline-success" type="submit">Restore</button></form></td>
                </tr>
            @empty
                <tr><td class="text-center text-muted py-4" colspan="4">No archived dogs.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $inactiveDogs->links('pagination::bootstrap-5') }}</div>
@endsection
