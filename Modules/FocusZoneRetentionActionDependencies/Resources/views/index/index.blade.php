<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Action Dependencies</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><main class="container py-4">
<h1 class="h3 mb-3">Retention Action Dependencies</h1>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="card mb-4"><div class="card-body"><form method="POST" action="{{ route('focus-zone.retention-action-dependencies.store') }}">@csrf
<div class="row g-3"><div class="col-md-5"><label class="form-label">Action</label><select class="form-select" name="action_id" required><option value="">Select action</option>@foreach($actions as $action)<option value="{{ $action->id }}">{{ $action->action_title }}</option>@endforeach</select></div>
<div class="col-md-5"><label class="form-label">Depends on</label><select class="form-select" name="depends_on_action_id" required><option value="">Select prerequisite</option>@foreach($actions as $action)<option value="{{ $action->id }}">{{ $action->action_title }}</option>@endforeach</select></div>
<div class="col-md-2"><label class="form-label">Note</label><input class="form-control" name="dependency_note" maxlength="500"></div></div><button class="btn btn-primary mt-3">Add dependency</button></form></div></div>
<div class="card"><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Action ID</th><th>Prerequisite ID</th><th>Note</th><th></th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ $item->action_id }}</td><td>{{ $item->depends_on_action_id }}</td><td>{{ $item->dependency_note }}</td><td><form method="POST" action="{{ route('focus-zone.retention-action-dependencies.destroy', $item) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form></td></tr>@empty<tr><td colspan="4" class="text-center text-muted">No dependencies recorded.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $items->links() }}</div></div></main></body></html>
