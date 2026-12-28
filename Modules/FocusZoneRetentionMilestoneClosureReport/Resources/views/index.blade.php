@extends('layouts.app')
@section('content')
<div class="container py-4">
<div class="d-flex justify-content-between"><h2>Retention Milestone Closure Report</h2><a class="btn btn-outline-primary" href="{{ route('my-focus-zone-retention-milestone-closure-report.export') }}">Export sign-offs CSV</a></div>
<p class="text-muted">Informational summary of personal records. It is not a compliance certificate or formal approval.</p>
<div class="row g-3 mb-4">@foreach($summary as $table=>$count)<div class="col-md-3"><div class="card"><div class="card-body"><div class="small text-muted">{{ Str::headline(str_replace('focus_zone_retention_milestone_','',$table)) }}</div><div class="fs-3">{{ $count===null?'Not installed':$count }}</div></div></div></div>@endforeach</div>
<div class="card mb-4"><div class="card-body"><h5>Checklist completion by milestone</h5><table class="table"><thead><tr><th>Milestone</th><th>Items</th><th>Completed</th></tr></thead><tbody>@forelse($checklist as $r)<tr><td>{{ $r->milestone_id }}</td><td>{{ $r->total }}</td><td>{{ $r->completed }}</td></tr>@empty<tr><td colspan="3">No checklist data.</td></tr>@endforelse</tbody></table></div></div>
<div class="card"><div class="card-body"><h5>Recent sign-offs</h5><table class="table"><thead><tr><th>Milestone</th><th>Reviewer</th><th>Requested</th><th>Status</th><th>Response date</th></tr></thead><tbody>@forelse($signoffs as $r)<tr><td>{{ $r->milestone_id }}</td><td>{{ $r->reviewer_name }}</td><td>{{ $r->requested_on }}</td><td>{{ Str::headline($r->status) }}</td><td>{{ $r->responded_on }}</td></tr>@empty<tr><td colspan="5">No sign-offs.</td></tr>@endforelse</tbody></table></div></div>
</div>
@endsection
