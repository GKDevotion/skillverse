@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Retention Milestone Closure Blockers</h2>
<p class="text-muted">Personal milestone tracking. Entries are user-reported and are not independently verified.</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="card mb-4"><div class="card-body"><form method="POST" action="{{ route('my-focus-zone-retention-milestone-closure-blockers.store') }}">@csrf
<div class="row g-2"><div class="col-md-2"><label>Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div><div class="col-md-4"><label>Blocker title</label><input class="form-control" name="blocker_title" required></div><div class="col-md-2"><label>Severity</label><select class="form-select" name="severity"><option>low</option><option>medium</option><option>high</option><option>critical</option></select></div><div class="col-md-2"><label>Owner</label><input class="form-control" name="owner_name"></div><div class="col-md-2"><label>Target date</label><input class="form-control" type="date" name="target_resolution_on"></div><div class="col-12"><label>Description</label><textarea class="form-control" name="description"></textarea></div></div><button class="btn btn-primary mt-3">Save record</button></form></div></div>
<div class="table-responsive"><table class="table table-striped"><thead><tr><th>Milestone</th><th>Blocker</th><th>Severity</th><th>Owner</th><th>Target</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($rows as $r)<tr><td>{{ $r->milestone_id }}</td><td>{{ $r->blocker_title }}<div class="small text-muted">{{ $r->description }}</div></td><td>{{ ucfirst($r->severity) }}</td><td>{{ $r->owner_name }}</td><td>{{ $r->target_resolution_on }}</td><td>{{ Str::headline($r->status) }}</td><td><form method="POST" action="{{ route('my-focus-zone-retention-milestone-closure-blockers.destroy',$r->id) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@empty<tr><td colspan="8">No records yet.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}</div>
@endsection
