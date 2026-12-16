@extends('layouts.app')

@section('title', 'Reports | BarkTrace')

@push('styles')
<style>
    .report-summary-card {
        border: 1px solid #e6eee9;
        border-radius: 1rem;
    }

    .report-summary-card .report-summary-value {
        color: #15362f;
        font-size: 2rem;
        font-weight: 700;
    }

    @media print {
        .app-sidebar,
        .app-content > .navbar,
        .report-controls,
        .no-print {
            display: none !important;
        }

        #app-shell,
        .app-content {
            display: block !important;
            width: 100% !important;
        }

        .app-content main {
            padding: 0 !important;
        }

        .report-summary-card,
        .card {
            box-shadow: none !important;
        }
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <p class="text-success small text-uppercase fw-semibold mb-1">Shelter activity</p>
        <h1 class="h3 mb-1">Weekly and Monthly Reports</h1>
        <p class="text-muted mb-0">Review dog intake, impound records, and adoption applications.</p>
    </div>
    <button class="btn btn-outline-primary no-print" type="button" onclick="window.print()">
        <i class="fa-solid fa-print me-2" aria-hidden="true"></i>Print / Save as PDF
    </button>
</div>

<form class="card report-controls shadow-sm mb-4" method="GET" action="{{ route('admin.reports') }}">
    <div class="card-body">
        <div class="row align-items-end g-3">
            <div class="col-md-4">
                <label class="form-label" for="period">Report period</label>
                <select class="form-select" id="period" name="period">
                    <option value="month" @selected($period === 'month')>Monthly summary</option>
                    <option value="week" @selected($period === 'week')>Weekly summary</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="date">Choose a date in the period</label>
                <input class="form-control" id="date" type="date" name="date" value="{{ $selectedDate }}" required>
            </div>
            <div class="col-md-4">
                <div class="d-grid gap-2">
                    <button class="btn btn-primary" type="submit" formaction="{{ route('admin.reports.pdf') }}">
                        <i class="fa-solid fa-file-pdf me-2" aria-hidden="true"></i>Generate report
                    </button>
                    <button class="btn btn-outline-secondary" type="submit">View summary</button>
                </div>
            </div>
        </div>
    </div>
</form>

<section class="mb-4" aria-labelledby="report-summary-heading">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h2 class="h4 mb-1" id="report-summary-heading">{{ $reportTitle }}</h2>
            <p class="text-muted mb-0">{{ $dateRangeLabel }}</p>
        </div>
        <span class="badge rounded-pill text-bg-light border text-dark">{{ now()->format('M d, Y h:i A') }}</span>
    </div>

    <div class="row g-3">
        @foreach([
            ['Dogs added', $totalDogsAdded, 'fa-dog'],
            ['Impound records', $totalImpoundRecords, 'fa-house-lock'],
            ['Applications received', $totalApplications, 'fa-file-signature'],
            ['Pending applications', $pendingApplications, 'fa-hourglass-half'],
            ['Approved applications', $approvedApplications, 'fa-circle-check'],
            ['Rejected applications', $rejectedApplications, 'fa-circle-xmark'],
        ] as [$label, $total, $icon])
            <div class="col-sm-6 col-xl-4">
                <article class="card report-summary-card h-100 shadow-sm">
                    <div class="card-body d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <p class="text-muted small mb-1">{{ $label }}</p>
                            <div class="report-summary-value">{{ $total }}</div>
                        </div>
                        <i class="fa-solid {{ $icon }} fs-2 text-primary" aria-hidden="true"></i>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Report details</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>Activity</th><th class="text-end">Total</th></tr>
            </thead>
            <tbody>
                <tr><td>Dog records added during the period</td><td class="text-end fw-semibold">{{ $totalDogsAdded }}</td></tr>
                <tr><td>Dogs impounded during the period</td><td class="text-end fw-semibold">{{ $totalImpoundRecords }}</td></tr>
                <tr><td>Adoption applications received</td><td class="text-end fw-semibold">{{ $totalApplications }}</td></tr>
                <tr><td>Applications pending review</td><td class="text-end fw-semibold">{{ $pendingApplications }}</td></tr>
                <tr><td>Applications approved</td><td class="text-end fw-semibold">{{ $approvedApplications }}</td></tr>
                <tr><td>Applications rejected</td><td class="text-end fw-semibold">{{ $rejectedApplications }}</td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
