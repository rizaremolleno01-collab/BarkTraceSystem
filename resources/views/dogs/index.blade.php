@extends('layouts.app')

@section('title', 'Dog Management | BarkTrace')

@push('styles')
<style>
    .dog-portrait {
        display: inline-grid;
        width: 3.5rem;
        height: 3.5rem;
        flex: 0 0 auto;
        place-items: center;
        overflow: hidden;
        border: 1px solid #f0dfc7;
        border-radius: 1rem;
        background: #fff3dd;
    }

    .dog-portrait img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .dog-sticker {
        font-size: 2rem;
        line-height: 1;
    }

    .dog-action-heading,
    .dog-action-cell {
        position: sticky;
        right: 0;
        z-index: 2;
        min-width: 150px;
        background: var(--bs-table-bg, #fff);
        box-shadow: -.75rem 0 1rem rgba(20, 45, 37, .08);
    }

    .dog-action-heading {
        z-index: 3;
        background: #f8f9fa;
    }

    .dog-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: .45rem;
    }

    .dog-action-icon {
        display: inline-grid;
        width: 2.25rem;
        height: 2.25rem;
        padding: 0;
        place-items: center;
        box-shadow: 0 .25rem .65rem rgba(20, 45, 37, .12);
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1">Dog Management</h1>
        <p class="text-muted mb-0">Add, update, and manage dog records.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('dogs.create') }}">Add New Dog</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Dog</th><th>QR Code</th><th>Breed</th><th>Age / Gender</th><th>Color</th><th>Date Impounded</th><th>Location</th><th>Status</th><th class="dog-action-heading text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($dogs as $dog)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="dog-portrait">
                                @if($dog->image)
                                    <img src="{{ asset('storage/'.$dog->image) }}" alt="Photo of {{ $dog->dog_name ?: 'Dog #'.$dog->id }}" loading="lazy">
                                @else
                                    <span class="dog-sticker" role="img" aria-label="Dog sticker for {{ $dog->dog_name ?: 'Dog #'.$dog->id }}">&#128054;</span>
                                @endif
                            </span>
                            <span class="fw-semibold">{{ $dog->dog_name ?: 'Dog #'.$dog->id }}</span>
                        </div>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('dogs.qr-code', $dog) }}" target="_blank" rel="noopener">
                            <img src="{{ route('dogs.qr-code', $dog) }}" alt="QR code for {{ $dog->dog_name }}" width="72" height="72">
                        </a>
                        <div class="small text-muted">{{ $dog->qr_code ?: 'QR code' }}</div>
                    </td>
                    <td>{{ $dog->breed }}</td>
                    <td>{{ $dog->age === null ? '—' : $dog->age }} / {{ $dog->gender ?: '—' }}</td>
                    <td>{{ $dog->color }}</td>
                    <td>{{ $dog->date_impounded?->format('M d, Y') ?? '—' }}</td>
                    <td>{{ $dog->location_found ?: $dog->capture_location }}</td>
                    <td><span class="badge text-bg-secondary">{{ ucfirst($dog->dog_status) }}</span></td>
                    <td class="dog-action-cell">
                        <div class="dog-actions">
                            <a class="btn btn-sm btn-outline-primary rounded-circle dog-action-icon" href="{{ route('dogs.edit', $dog->id) }}" title="Edit dog" aria-label="Edit {{ $dog->dog_name }}">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form class="m-0" method="POST" action="{{ route('dogs.destroy', $dog->id) }}" data-confirm-message="Delete this dog record?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger rounded-circle dog-action-icon" type="submit" title="Delete dog" aria-label="Delete {{ $dog->dog_name }}">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                            <form class="m-0" method="POST" action="{{ route('dogs.remove', $dog->id) }}" data-confirm-message="Archive this dog record?">
                                @csrf
                                <button class="btn btn-sm btn-outline-secondary rounded-circle dog-action-icon" type="submit" title="Archive dog" aria-label="Archive {{ $dog->dog_name }}">
                                    <i class="fa-solid fa-box-archive"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td class="text-center text-muted py-4" colspan="9">No dog records found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $dogs->links('pagination::bootstrap-5') }}</div>
@endsection
