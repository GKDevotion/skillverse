@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div><h3 class="mb-1">Retention Action Health</h3><p class="text-muted mb-0">A consolidated view of due dates, escalations and checklist progress.</p></div>
        <a href="{{ route('focus-zone-retention-action-health.export') }}" class="btn btn-outline-primary">Export CSV</a>
    </div>
    <div class="row g-3 mb-4">
        @foreach(['total' => 'Total actions', 'overdue' => 'Overdue actions', 'open_escalations' => 'Open escalations', 'checklist_pending' => 'Checklist steps pending'] as $key => $label)
            <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="small text-muted">{{ $label }}</div><div class="fs-3 fw-semibold">{{ number_format($summary[$key]) }}</div></div></div></div>
        @endforeach
    </div>
    <div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Action</th><th>Archive</th><th>Due</th><th>Status</th><th>Open escalations</th><th>Checklist progress</th></tr></thead><tbody>
        @forelse($actions as $action)
            <tr><td>{{ $action->action_title }}</td><td>#{{ $action->archive_id }}</td>
                <td>{{ $action->due_on ? \Illuminate\Support\Carbon::parse($action->due_on)->format('d M Y') : '—' }}</td>
                <td>{{ ucfirst($action->status) }}</td><td>{{ $action->open_escalations }}</td>
                <td>{{ $action->completed_checklist_items }} / {{ $action->checklist_items }}</td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">No retention action records.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $actions->links() }}</div></div>
    <p class="small text-muted mt-3">Metrics are operational indicators based on your records; they are not a legal compliance assessment.</p>
</div>
@endsection
