@extends('layouts.app')

@section('title', 'Edit Dog | BarkTrace')

@section('content')
<h1 class="h3 mb-3">Edit {{ $dog->dog_name }}</h1>
<div class="card shadow-sm"><div class="card-body">
    @include('dogs._form', ['dog' => $dog])
</div></div>
@endsection
