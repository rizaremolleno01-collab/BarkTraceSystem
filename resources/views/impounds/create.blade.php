@extends('layouts.app')

@section('title', 'Add Impound Record | BarkTrace')

@section('content')
<h1 class="h3 mb-3">Add Impound Record</h1>
<div class="card shadow-sm"><div class="card-body">
    @include('impounds._form', ['record' => null])
</div></div>
@endsection
