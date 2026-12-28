@extends('layouts.app')
@section('content')
<div class="container py-4">
<h2>Retention Milestone Closure Dashboard</h2>
<p class="text-muted">A personal progress snapshot. Counts are informational and do not certify legal, regulatory, or policy compliance.</p>
<div class="row g-3 mb-4">
@foreach($counts as $table=>$count)<div class="col-md-4"><div class="card h-100"><div class="card-body"><div class="small text-muted">{{ Str::headline(str_replace('focus_zone_retention_','',$table)) }}</div><div class="fs-3 fw-semibold">{{ $count === null ? 'Not installed' : $count }}</div></div></div></div>@endforeach
</div>
<div class="card"><div class="card-body"><h5>Recent milestones</h5><div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Milestone</th><th>Status</th><th>Due</th></tr></thead><tbody>
@forelse($milestones as $m)<tr><td>{{ $m->id }}</td><td>{{ $m->milestone_title ?? 'Milestone '.$m->id }}</td><td>{{ $m->status ?? '—' }}</td><td>{{ $m->due_on ?? '—' }}</td></tr>@empty<tr><td colspan="4">No milestone records found.</td></tr>@endforelse
</tbody></table></div></div></div>
</div>
@endsection
