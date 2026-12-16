@extends('layouts.app')

@section('title', $dog->dog_name.' | BarkTrace')

@section('content')
<a href="{{ route('dogs.available') }}" class="btn btn-link px-0 mb-2">← Available Dogs</a>
<div class="row g-4">
    @if($dog->image)
        <div class="col-lg-5">
            <img class="img-fluid rounded border" src="{{ asset('storage/'.$dog->image) }}" alt="{{ $dog->dog_name }}">
        </div>
    @endif
    <div class="{{ $dog->image ? 'col-lg-7' : 'col-lg-8' }}">
        <h1 class="h2">{{ $dog->dog_name }}</h1>
        <p class="text-muted">{{ $dog->breed }} · {{ $dog->age ?? 'Age unknown' }} · {{ $dog->gender }}</p>
        <dl class="row">
            <dt class="col-sm-4">Color</dt><dd class="col-sm-8">{{ $dog->color }}</dd>
            <dt class="col-sm-4">Date Impounded</dt><dd class="col-sm-8">{{ $dog->date_impounded?->format('M d, Y') ?? '—' }}</dd>
            <dt class="col-sm-4">Location Found</dt><dd class="col-sm-8">{{ $dog->location_found }}</dd>
        </dl>
        <p>{{ $dog->description }}</p>
    </div>
</div>
@auth
    @if(!auth()->user()->isAdmin())
        <div class="card mt-4 shadow-sm">
            <div class="card-body">
                <h2 class="h5">Apply to adopt {{ $dog->dog_name }}</h2>
                <form action="{{ route('adoptions.store', $dog) }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="applicant_name">Full name</label>
                            <input class="form-control" id="applicant_name" name="applicant_name" value="{{ old('applicant_name', auth()->user()->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <input class="form-control" id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="contact_number">Contact number</label>
                            <input class="form-control" id="contact_number" name="contact_number" value="{{ old('contact_number', auth()->user()->phone) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="address">Address</label>
                            <input class="form-control" id="address" name="address" value="{{ old('address', auth()->user()->address) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="reason">Why would you like to adopt this dog?</label>
                            <textarea class="form-control" id="reason" name="reason" rows="3" required>{{ old('reason') }}</textarea>
                        </div>
                    </div>
                    <button class="btn btn-primary mt-3" type="submit">Submit application</button>
                </form>
            </div>
        </div>
    @endif
@else
    <a class="btn btn-primary mt-3" href="{{ route('login') }}">Login to apply</a>
@endauth
@endsection
