@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Retention Milestone Sign-off Register</h2>
<p class="text-muted">Personal tracking record linked by milestone ID. Entries are user-reported and not independently verified.</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="card mb-4"><div class="card-body"><form method="POST" action="{{ route('my-focus-zone-retention-milestone-signoffs.store') }}">@csrf
<div class="row g-2">
<div class="col-md-2"><label class="form-label">Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div>
<div class="col-md-3"><label class="form-label">Reviewer</label><input class="form-control" name="reviewer_name" maxlength="150" required></div>
<div class="col-md-2"><label class="form-label">Role</label><input class="form-control" name="reviewer_role"></div>
<div class="col-md-2"><label class="form-label">Requested on</label><input class="form-control" type="date" name="requested_on" value="{{ now()->toDateString() }}" required></div>
<div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="requested">Requested</option><option value="approved">Approved</option><option value="changes_requested">Changes requested</option><option value="declined">Declined</option></select></div>
<div class="col-12"><label class="form-label">Response note</label><textarea class="form-control" name="response_note"></textarea></div>
<div class="col-md-3"><label class="form-label">Responded on</label><input class="form-control" type="date" name="responded_on"></div></div><button class="btn btn-primary mt-3">Save record</button></form></div></div>
<div class="table-responsive"><table class="table table-striped"><thead><tr><th>Milestone</th><th>Reviewer</th><th>Role</th><th>Requested</th><th>Status</th><th>Response</th><th>Response note</th><th></th></tr></thead><tbody>
@forelse($rows as $row)<tr><td>{{ $row->milestone_id }}</td><td>{{ $row->reviewer_name }}</td><td>{{ $row->reviewer_role }}</td><td>{{ $row->requested_on }}</td><td>{{ Str::headline($row->status) }}</td><td>{{ $row->responded_on }}</td><td>{{ $row->response_note }}</td><td><form method="POST" action="{{ route('my-focus-zone-retention-milestone-signoffs.destroy',$row->id) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@empty<tr><td colspan="8">No records yet.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}</div>
@endsection
