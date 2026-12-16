@extends('layouts.app')

@section('title', 'Add Dog | BarkTrace')

@section('content')
<h1 class="h3 mb-3">Add New Dog</h1>
<div class="card shadow-sm"><div class="card-body">
    @include('dogs._form', ['dog' => null])
</div></div>
@endsection
