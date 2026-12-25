@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Daily Focus Environment Log</h2><p class="text-muted">Record how long you prepared your environment and how ready you felt.</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card mb-4"><div class="card-body"><form method="POST" action="{{ route('focus-zone-sessions.store') }}">@csrf
<div class="row g-3"><div class="col-md-3"><label class="form-label">Date</label><input class="form-control" type="date" name="session_date" value="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" required></div>
<div class="col-md-3"><label class="form-label">Focus zone</label><select class="form-select" name="focus_zone_id"><option value="">General environment</option>@foreach($zones as $zone)<option value="{{ $zone->id }}">{{ $zone->name }}</option>@endforeach</select></div>
<div class="col-md-2"><label class="form-label">Preparation minutes</label><input class="form-control" type="number" name="prepared_minutes" min="0" max="1440" value="5" required></div>
<div class="col-md-2"><label class="form-label">Readiness (1–5)</label><select class="form-select" name="readiness_rating"><option value="">—</option>@for($i=1;$i<=5;$i++)<option value="{{ $i }}">{{ $i }}</option>@endfor</select></div>
<div class="col-md-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="2" maxlength="2000" placeholder="What helped you get ready?"></textarea></div>
<div class="col-12"><button class="btn btn-primary">Save daily log</button></div></div></form></div></div>
<h4>Recent logs</h4><div class="table-responsive"><table class="table table-striped"><thead><tr><th>Date</th><th>Zone</th><th>Preparation</th><th>Readiness</th><th>Notes</th></tr></thead><tbody>
@forelse($sessions as $session)<tr><td>{{ $session->session_date->format('d M Y') }}</td><td>{{ $session->zone?->name ?? 'General' }}</td><td>{{ $session->prepared_minutes }} min</td><td>{{ $session->readiness_rating ? $session->readiness_rating.'/5':'—' }}</td><td>{{ $session->notes }}</td></tr>@empty<tr><td colspan="5">No logs recorded.</td></tr>@endforelse
</tbody></table></div>{{ $sessions->links() }}</div>
@endsection
