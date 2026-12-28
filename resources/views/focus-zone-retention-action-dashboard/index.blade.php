@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div><h3 class="mb-1">Retention Action Dashboard</h3><p class="text-muted mb-0">Your follow-up workload and supporting evidence.</p></div>
        <a href="{{ route('focus-zone-retention-action-dashboard.export') }}" class="btn btn-outline-primary">Export CSV</a>
    </div>

    <div class="row g-3 mb-4">
        @foreach(['total' => 'Total actions', 'pending' => 'Pending', 'overdue' => 'Overdue', 'completed' => 'Completed', 'evidence' => 'Evidence files'] as $key => $label)
            <div class="col-6 col-lg">
                <div class="card h-100"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="fs-3 fw-semibold">{{ number_format($summary[$key]) }}</div></div></div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Action</th><th>Archive</th><th>Due date</th><th>Status</th><th>Evidence</th></tr></thead>
                <tbody>
                @forelse($actions as $action)
                    <tr>
                        <td>{{ $action->action_title }}</td>
                        <td>#{{ $action->archive_id }}</td>
                        <td>{{ $action->due_on ? \Illuminate\Support\Carbon::parse($action->due_on)->format('d M Y') : '—' }}</td>
                        <td>{{ ucfirst($action->status) }}</td>
                        <td>{{ $action->evidence_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No retention actions available.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $actions->links() }}</div>
    </div>
    <p class="small text-muted mt-3">This dashboard is an operational tracker only. It does not determine legal retention obligations or dispose of archives.</p>
</div>
@endsection
