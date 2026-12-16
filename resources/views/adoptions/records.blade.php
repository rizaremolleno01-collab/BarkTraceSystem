@extends('layouts.app')

@section('title', 'Adoption Records | BarkTrace')

@section('content')
<h1 class="h3 mb-1">Adoption Records</h1>
<p class="text-muted mb-4">Completed adoptions and approved applicants.</p>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-light"><tr><th>Dog</th><th>Adopter</th><th>Email</th><th>Contact</th><th>Address</th><th>Approved</th></tr></thead>
            <tbody>
            @forelse($requests as $adoption)
                <tr>
                    <td>{{ $adoption->dog->dog_name }}</td>
                    <td>{{ $adoption->applicant_name }}</td>
                    <td>{{ $adoption->email }}</td>
                    <td>{{ $adoption->contact_number }}</td>
                    <td>{{ $adoption->address }}</td>
                    <td>{{ $adoption->updated_at->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr><td class="text-center text-muted py-4" colspan="6">No approved adoptions yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $requests->links('pagination::bootstrap-5') }}</div>
@endsection
