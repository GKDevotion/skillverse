@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div><h3 class="mb-1">Milestone Risk & Change Insights</h3><p class="text-muted mb-0">A personal overview of milestone risks and recorded changes.</p></div>
        <a class="btn btn-outline-primary" href="{{ route('focus-zone.retention.milestone-insights.export') }}">Export CSV</a>
    </div>
    <div class="row g-3 mb-4">
        @foreach([['Total risks','total_risks'],['Open / active risks','open_risks'],['Unresolved critical','critical_risks'],['Resolved risks','resolved_risks'],['Change records','change_records'],['Changes in 30 days','recent_changes']] as [$label,$key])
            <div class="col-6 col-lg-4"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="display-6 fw-semibold">{{ number_format($summary[$key]) }}</div></div></div></div>
        @endforeach
    </div>
    <div class="card border-0 shadow-sm mb-4"><div class="card-header bg-white fw-semibold">Recent risks</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Risk</th><th>Milestone</th><th>Severity</th><th>Status</th></tr></thead><tbody>
        @forelse($riskRows as $r)<tr><td>{{ $r->risk_title }}</td><td>#{{ $r->milestone_id }}</td><td>{{ ucfirst($r->severity) }}</td><td>{{ ucfirst($r->status) }}</td></tr>@empty<tr><td colspan="4" class="text-muted text-center py-3">No risk records.</td></tr>@endforelse
    </tbody></table></div></div>
    <div class="card border-0 shadow-sm"><div class="card-header bg-white fw-semibold">Recent milestone changes</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Date</th><th>Milestone</th><th>Field</th><th>Old value</th><th>New value</th></tr></thead><tbody>
        @forelse($changeRows as $c)<tr><td>{{ \Illuminate\Support\Carbon::parse($c->changed_at)->format('d M Y') }}</td><td>#{{ $c->milestone_id }}</td><td>{{ $c->field_name }}</td><td>{{ $c->old_value }}</td><td>{{ $c->new_value }}</td></tr>@empty<tr><td colspan="5" class="text-muted text-center py-3">No change records.</td></tr>@endforelse
    </tbody></table></div></div>
</div>
@endsection
