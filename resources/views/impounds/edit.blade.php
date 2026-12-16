@extends('layouts.app')

@section('title', 'Edit Impound Record | BarkTrace')

@section('content')
<h1 class="h3 mb-3">Edit Impound Record</h1>
<div class="card shadow-sm"><div class="card-body">
    @include('impounds._form', ['record' => $record])
</div></div>
@endsection
