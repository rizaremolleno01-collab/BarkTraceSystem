@extends('layouts.app')

@section('title', 'Adoption Requests | BarkTrace')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h1 class="h3 mb-1">Adoption Requests</h1><p class="text-muted mb-0">Review and process applicant requests.</p></div>
    <a class="btn btn-outline-primary" href="{{ route('adoptions.records') }}">Approved Records</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-light"><tr><th>Applicant</th><th>Dog</th><th>Contact</th><th>Address</th><th>Reason</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($requests as $adoption)
                <tr>
                    <td>{{ $adoption->applicant_name }}<br><small class="text-muted">{{ $adoption->email }}</small></td>
                    <td>{{ $adoption->dog->dog_name }}</td>
                    <td>{{ $adoption->contact_number }}</td>
                    <td>{{ $adoption->address }}</td>
                    <td>{{ $adoption->reason }}</td>
                    <td><span class="badge text-bg-{{ $adoption->status === 'approved' ? 'success' : ($adoption->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($adoption->status) }}</span></td>
                    <td class="text-nowrap">
                        @if($adoption->status === 'pending')
                            <form class="d-inline" method="POST" action="{{ route('adoptions.approve', $adoption) }}">
                                @csrf
                                <button class="btn btn-sm btn-success" type="submit">Approve</button>
                            </form>
                            <form class="d-inline" method="POST" action="{{ route('adoptions.reject', $adoption) }}">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger" type="submit">Reject</button>
                            </form>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td class="text-center text-muted py-4" colspan="7">No adoption requests found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $requests->links('pagination::bootstrap-5') }}</div>
@endsection
