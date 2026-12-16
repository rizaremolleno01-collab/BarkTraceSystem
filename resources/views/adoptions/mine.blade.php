@extends('layouts.app')

@section('title', 'My Adoption Requests | BarkTrace')

@section('content')
<h1 class="h3 mb-1">My Adoption Requests</h1>
<p class="text-muted mb-4">Check the current status of your applications.</p>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-light"><tr><th>Dog</th><th>Submitted</th><th>Status</th><th>Reason</th></tr></thead>
            <tbody>
            @forelse($requests as $adoption)
                <tr>
                    <td>{{ $adoption->dog->dog_name }}</td>
                    <td>{{ $adoption->created_at->format('M d, Y') }}</td>
                    <td><span class="badge text-bg-{{ $adoption->status === 'approved' ? 'success' : ($adoption->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($adoption->status) }}</span></td>
                    <td>{{ $adoption->reason }}</td>
                </tr>
            @empty
                <tr><td class="text-center text-muted py-4" colspan="4">You have not submitted any applications.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $requests->links('pagination::bootstrap-5') }}</div>
@endsection
