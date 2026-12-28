@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Retention Milestone Closure Checklist</h2>
<p class="text-muted">Personal tracking record linked by milestone ID. Entries are user-reported and not independently verified.</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="card mb-4"><div class="card-body"><form method="POST" action="{{ route('my-focus-zone-retention-milestone-closure-checklists.store') }}">@csrf
<div class="row g-2">
<div class="col-md-2"><label class="form-label">Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div>
<div class="col-md-5"><label class="form-label">Checklist item</label><input class="form-control" name="item_title" maxlength="180" required></div>
<div class="col-md-2"><label class="form-label">Complete?</label><select class="form-select" name="is_complete"><option value="0">No</option><option value="1">Yes</option></select></div>
<div class="col-md-3"><label class="form-label">Evidence / note</label><input class="form-control" name="evidence_note" maxlength="2000"></div></div><button class="btn btn-primary mt-3">Save record</button></form></div></div>
<div class="table-responsive"><table class="table table-striped"><thead><tr><th>Milestone</th><th>Item</th><th>Complete</th><th>Completed at</th><th>Note</th><th></th></tr></thead><tbody>
@forelse($rows as $row)<tr><td>{{ $row->milestone_id }}</td><td>{{ $row->item_title }}</td><td>{{ $row->is_complete ? "Yes" : "No" }}</td><td>{{ $row->completed_at }}</td><td>{{ $row->evidence_note }}</td><td><form method="POST" action="{{ route('my-focus-zone-retention-milestone-closure-checklists.destroy',$row->id) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@empty<tr><td colspan="8">No records yet.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}</div>
@endsection
