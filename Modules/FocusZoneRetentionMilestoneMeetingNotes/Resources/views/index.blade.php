@extends('layouts.app')
@section('content')
<div class="container py-4">
<h2>Retention Milestone Meeting Notes</h2>
<p class="text-muted">Personal tracking records linked by milestone ID. Entries are not independently verified.</p>
@if(session('success'))<div class="alert alert-success">{ session('success') }</div>@endif
@if($errors->any())<div class="alert alert-danger">{ $errors->first() }</div>@endif
<div class="card mb-4"><div class="card-body"><form method="POST" action="{{ route('my-focus-zone-retention-milestone-meeting-notes.store') }}">@csrf
<div class="row g-2">
<div class="col-md-3"><label class="form-label">Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div>
<div class="col-md-5"><label class="form-label">Meeting title</label><input class="form-control" name="meeting_title" maxlength="180" required></div>
<div class="col-md-4"><label class="form-label">Recorded on</label><input class="form-control" type="date" name="recorded_on" value="{{ now()->toDateString() }}" required></div>
<div class="col-md-6"><label class="form-label">Attendees</label><textarea class="form-control" name="attendees" maxlength="2000"></textarea></div>
<div class="col-md-6"><label class="form-label">Discussion</label><textarea class="form-control" name="discussion" maxlength="10000" required></textarea></div>
<div class="col-12"><label class="form-label">Decisions</label><textarea class="form-control" name="decisions" maxlength="5000"></textarea></div></div>
<div class="mt-3"><button class="btn btn-primary">Save record</button></div></form></div></div>
<div class="table-responsive"><table class="table table-striped"><thead><tr><th>Milestone</th><th>Meeting</th><th>Date</th><th>Discussion</th><th>Decisions</th><th></th></tr></thead><tbody>
@forelse($rows as $row)<tr><td>{{ $row->milestone_id }}</td><td>{{ $row->meeting_title }}</td><td>{{ $row->recorded_on }}</td><td>{{ Str::limit($row->discussion,100) }}</td><td>{{ Str::limit($row->decisions,80) }}</td><td><form method="POST" action="{{ route('my-focus-zone-retention-milestone-meeting-notes.destroy',$row->id) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@empty<tr><td colspan="7">No records yet.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}
</div>
@endsection
