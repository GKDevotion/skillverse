@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Archive Retention Review</h1>
    <p class="text-muted">Identify older archive entries for a manual retention review. Nothing is automatically deleted.</p>
    <form method="GET" class="row g-2 align-items-end mb-4">
        <div class="col-md-4">
            <label class="form-label">Review age threshold (days)</label>
            <input class="form-control" type="number" min="1" max="3650" name="age_days" value="{{ $ageDays }}">
        </div>
        <div class="col-md-3"><button class="btn btn-outline-primary">Apply</button></div>
    </form>
    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card h-100"><div class="card-body"><div class="text-muted">Currently archived</div><div class="display-6">{{ $total }}</div></div></div></div>
        <div class="col-md-4"><div class="card h-100"><div class="card-body"><div class="text-muted">At or beyond threshold</div><div class="display-6">{{ $olderThan }}</div></div></div></div>
        <div class="col-md-4"><div class="card h-100"><div class="card-body"><div class="text-muted">Newer than threshold</div><div class="display-6">{{ $recent }}</div></div></div></div>
    </div>
    <div class="card"><div class="card-header">Entries to review</div><div class="card-body">
        @forelse($reviewCandidates as $archive)
            <div class="border-bottom py-2 d-flex justify-content-between flex-wrap">
                <span>Dispute #{{ $archive->dispute_id }} · {{ str_replace('_', ' ', ucfirst($archive->archive_reason)) }}</span>
                <strong>{{ $archive->archived_at?->format('d M Y') }}</strong>
            </div>
        @empty <p class="text-muted mb-0">No entries currently meet this age threshold.</p> @endforelse
        {{ $reviewCandidates->links() }}
    </div></div>
</div>
@endsection
