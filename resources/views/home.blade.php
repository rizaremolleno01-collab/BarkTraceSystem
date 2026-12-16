@extends('layouts.app')

@section('title', 'Home | BarkTrace')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Welcome back, {{ auth()->user()->full_name }}</h1>
        <p class="text-muted mb-0">Browse dogs currently looking for a home.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('dogs.available') }}">Browse Available Dogs</a>
</div>
<div class="row g-3">
    @forelse($dogs as $dog)
        <div class="col-sm-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                @if($dog->image)
                    <img src="{{ asset('storage/'.$dog->image) }}" class="card-img-top" alt="{{ $dog->dog_name }}" style="height: 220px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h2 class="h5">{{ $dog->dog_name }}</h2>
                    <p class="text-muted mb-2">{{ $dog->breed }} · {{ $dog->gender }}</p>
                    <p class="mb-3">{{ $dog->location_found }}</p>
                    <a class="btn btn-outline-primary" href="{{ route('dogs.public-show', $dog) }}">View details</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><p class="text-muted">There are no dogs available for adoption right now.</p></div>
    @endforelse
</div>
@endsection
