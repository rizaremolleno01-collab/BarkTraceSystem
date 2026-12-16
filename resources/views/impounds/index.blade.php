@extends('layouts.app')

@section('title', 'Impound Records | BarkTrace')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h1 class="h3 mb-1">Impound Records</h1><p class="text-muted mb-0">Record where and why dogs were impounded.</p></div>
    <a class="btn btn-primary" href="{{ route('impounds.create') }}">Add Impound Record</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-light"><tr><th>Dog Name</th><th>Date</th><th>Location Found</th><th>Reason</th><th>Remarks</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($records as $record)
                <tr>
                    <td>{{ $record->dog_name }}</td>
                    <td>{{ $record->date_impounded->format('M d, Y') }}</td>
                    <td>{{ $record->location_found }}</td>
                    <td>{{ $record->reason_for_impoundment }}</td>
                    <td>{{ $record->remarks ?: '—' }}</td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('impounds.edit', $record) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('impounds.destroy', $record) }}" data-confirm-message="Delete this impound record?">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td class="text-center text-muted py-4" colspan="6">No impound records found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $records->links('pagination::bootstrap-5') }}</div>
@endsection
