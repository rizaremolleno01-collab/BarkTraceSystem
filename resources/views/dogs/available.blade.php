@extends('layouts.app')

@section('title', 'Available Dogs | BarkTrace')

@section('content')
<h1 class="h3 mb-1">Available Dogs</h1>
<p class="text-muted mb-4">Meet dogs currently ready for adoption.</p>
<div class="row g-3">
    @forelse($dogs as $dog)
        <div class="col-sm-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                @if($dog->image)
                    <img src="{{ asset('storage/'.$dog->image) }}" class="card-img-top" alt="{{ $dog->dog_name }}" style="height: 220px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h2 class="h5">{{ $dog->dog_name }}</h2>
                    <p class="text-muted">{{ $dog->breed }} · {{ $dog->age ?? 'Age unknown' }} · {{ $dog->gender }}</p>
                    <p>{{ $dog->color }}</p>
                    <a class="btn btn-outline-primary" href="{{ route('dogs.public-show', $dog) }}">View dog</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><p class="text-muted">No dogs are currently available.</p></div>
    @endforelse
</div>
<div class="mt-3">{{ $dogs->links('pagination::bootstrap-5') }}</div>
@endsection
