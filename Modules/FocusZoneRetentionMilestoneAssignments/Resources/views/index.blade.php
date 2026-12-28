@extends('layouts.app')
@section('content')
<div class="container py-4">
<h2>Retention Milestone Responsibility Assignments</h2>
<p class="text-muted">Personal tracking records linked by milestone ID. Entries are not independently verified.</p>
@if(session('success'))<div class="alert alert-success">{ session('success') }</div>@endif
@if($errors->any())<div class="alert alert-danger">{ $errors->first() }</div>@endif
<div class="card mb-4"><div class="card-body"><form method="POST" action="{{ route('my-focus-zone-retention-milestone-assignments.store') }}">@csrf
<div class="row g-2">
<div class="col-md-3"><label class="form-label">Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div>
<div class="col-md-3"><label class="form-label">Assignee name</label><input class="form-control" name="assignee_name" maxlength="150" required></div>
<div class="col-md-3"><label class="form-label">Role</label><input class="form-control" name="assignee_role" maxlength="120"></div>
<div class="col-md-3"><label class="form-label">Due date</label><input class="form-control" type="date" name="due_on"></div>
<div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status"><option value="assigned">Assigned</option><option value="in_progress">In progress</option><option value="completed">Completed</option><option value="on_hold">On hold</option></select></div>
<div class="col-md-8"><label class="form-label">Responsibility</label><textarea class="form-control" name="responsibility" required maxlength="2000"></textarea></div></div>
<div class="mt-3"><button class="btn btn-primary">Save record</button></div></form></div></div>
<div class="table-responsive"><table class="table table-striped"><thead><tr><th>Milestone</th><th>Assignee</th><th>Role</th><th>Due</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($rows as $row)<tr><td>{{ $row->milestone_id }}</td><td>{{ $row->assignee_name }}</td><td>{{ $row->assignee_role }}</td><td>{{ $row->due_on }}</td><td>{{ ucfirst(str_replace('_',' ',$row->status)) }}</td><td><form method="POST" action="{{ route('my-focus-zone-retention-milestone-assignments.destroy',$row->id) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@empty<tr><td colspan="7">No records yet.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}
</div>
@endsection
