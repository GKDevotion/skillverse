@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Retention Milestone Handover Register</h2>
<p class="text-muted">Personal milestone tracking. Entries are user-reported and are not independently verified.</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="card mb-4"><div class="card-body"><form method="POST" action="{{ route('my-focus-zone-retention-milestone-handovers.store') }}">@csrf
<div class="row g-2"><div class="col-md-2"><label>Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div><div class="col-md-3"><label>Handover to</label><input class="form-control" name="handover_to" required></div><div class="col-md-2"><label>Role</label><input class="form-control" name="handover_role"></div><div class="col-md-2"><label>Handover date</label><input class="form-control" type="date" name="handover_on" required></div><div class="col-md-3"><label>Status</label><select class="form-select" name="handover_status"><option>planned</option><option>handed_over</option><option>acknowledged</option><option>returned</option></select></div><div class="col-12"><label>Scope summary</label><textarea class="form-control" name="scope_summary" required></textarea></div><div class="col-12"><label>Acknowledgement note</label><textarea class="form-control" name="acknowledgement_note"></textarea></div></div><button class="btn btn-primary mt-3">Save record</button></form></div></div>
<div class="table-responsive"><table class="table table-striped"><thead><tr><th>Milestone</th><th>Recipient</th><th>Role</th><th>Date</th><th>Status</th><th>Scope</th><th>Acknowledgement</th><th></th></tr></thead><tbody>
@forelse($rows as $r)<tr><td>{{ $r->milestone_id }}</td><td>{{ $r->handover_to }}</td><td>{{ $r->handover_role }}</td><td>{{ $r->handover_on }}</td><td>{{ Str::headline($r->handover_status) }}</td><td>{{ Str::limit($r->scope_summary,90) }}</td><td>{{ Str::limit($r->acknowledgement_note,70) }}</td><td><form method="POST" action="{{ route('my-focus-zone-retention-milestone-handovers.destroy',$r->id) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@empty<tr><td colspan="8">No records yet.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}</div>
@endsection
