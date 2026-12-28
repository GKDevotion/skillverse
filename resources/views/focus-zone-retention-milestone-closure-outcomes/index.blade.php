@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div><h1 class="h3 mb-1">Milestone Closure Outcomes</h1><p class="text-muted mb-0">A consolidated view of reopen requests, lessons, approvals and exceptions.</p></div>
        <a class="btn btn-outline-primary" href="{{ route('focus-zone.retention.milestone.closure-outcomes.export') }}">Export CSV</a>
    </div>
    <div class="row g-3 mb-4">
        @foreach(['reopen'=>'Reopen requests','lessons'=>'Lessons learned','approvals'=>'Approval requests','exceptions'=>'Closure exceptions'] as $key=>$label)
        <div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body">
            <div class="text-muted small">{{ $label }}</div>
            <div class="display-6">{{ $available[$key] ? $counts[$key] : '—' }}</div>
            <div class="small text-muted">{{ $available[$key] ? 'Your recorded items' : 'Related package not installed' }}</div>
        </div></div></div>
        @endforeach
    </div>
    <div class="card mb-3"><div class="card-header">Recent lessons learned</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Milestone</th><th>Lesson</th><th>Type</th><th>Impact</th><th>Date</th></tr></thead><tbody>
        @forelse($recentLessons as $row)<tr><td>#{{ $row->milestone_id }}</td><td>{{ $row->title }}</td><td>{{ ucfirst($row->lesson_type) }}</td><td>{{ ucfirst($row->impact_level) }}</td><td>{{ $row->created_at }}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-3">No lesson records available.</td></tr>@endforelse
    </tbody></table></div></div>
    <div class="card"><div class="card-header">Recent reopen requests</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Milestone</th><th>Request</th><th>Priority</th><th>Status</th><th>Date</th></tr></thead><tbody>
        @forelse($recentReopens as $row)<tr><td>#{{ $row->milestone_id }}</td><td>{{ $row->title }}</td><td>{{ ucfirst($row->priority) }}</td><td>{{ ucwords(str_replace('_',' ',$row->status)) }}</td><td>{{ $row->created_at }}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-3">No reopen requests available.</td></tr>@endforelse
    </tbody></table></div></div>
</div>
@endsection
