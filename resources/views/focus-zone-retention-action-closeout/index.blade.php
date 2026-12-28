@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-1">Retention Action Closeout Review</h3>
    <p class="text-muted">Review completed and cancelled action items and check whether evidence has been attached.</p>
    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Completed actions</div><div class="fs-3 fw-semibold">{{ number_format($totals['completed']) }}</div></div></div></div>
        <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Completed with evidence</div><div class="fs-3 fw-semibold">{{ number_format($totals['completed_with_evidence']) }}</div></div></div></div>
        <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Completed without evidence</div><div class="fs-3 fw-semibold">{{ number_format($totals['completed_without_evidence']) }}</div></div></div></div>
    </div>
    <div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Action</th><th>Archive</th><th>Status</th><th>Completed</th><th>Evidence</th><th>Notes</th></tr></thead>
        <tbody>
        @forelse($actions as $action)
            <tr><td>{{ $action->action_title }}</td><td>#{{ $action->archive_id }}</td><td>{{ ucfirst($action->status) }}</td>
                <td>{{ $action->completed_at ? \Illuminate\Support\Carbon::parse($action->completed_at)->format('d M Y') : '—' }}</td>
                <td>{{ $action->evidence_count }}</td><td>{{ $action->note_count }}</td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">No closed actions to review.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $actions->links() }}</div></div>
    <p class="small text-muted mt-3">This is an administrative checklist for your own records, not a legal compliance certification.</p>
</div>
@endsection
