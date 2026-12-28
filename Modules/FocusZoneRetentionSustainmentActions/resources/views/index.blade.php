@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">Retention Sustainment Actions</h1>
    <p class="text-muted">Define repeatable actions that help preserve outcomes after milestone closure.</p>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif

    <div class="card shadow-sm mb-4"><div class="card-body">
        <h2 class="h5">Add sustainment action</h2>
        <form method="POST" action="{{ route('focus-zone-retention-sustainment-actions.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Action title</label><input class="form-control" name="action_title" maxlength="180" required></div>
                <div class="col-md-3"><label class="form-label">Owner label</label><input class="form-control" name="owner_label" maxlength="120"></div>
                <div class="col-md-3"><label class="form-label">Target date</label><input class="form-control" type="date" name="target_date"></div>
                <div class="col-md-3"><label class="form-label">Milestone ID (optional)</label><input class="form-control" type="number" min="1" name="milestone_id"></div>
                <div class="col-md-3"><label class="form-label">Frequency</label><select class="form-select" name="frequency">@foreach(['one_time','weekly','monthly','quarterly','annual'] as $v)<option value="{{ $v }}">{{ ucfirst(str_replace('_',' ',$v)) }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status">@foreach(['planned','active','paused','completed'] as $v)<option value="{{ $v }}">{{ ucfirst($v) }}</option>@endforeach</select></div>
                <div class="col-12"><label class="form-label">Success measure</label><textarea class="form-control" name="success_measure" rows="2"></textarea></div>
                <div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="2"></textarea></div>
                <div class="col-12"><button class="btn btn-primary">Save action</button></div>
            </div>
        </form>
    </div></div>

    <div class="card shadow-sm"><div class="card-body"><div class="table-responsive"><table class="table table-striped align-middle">
        <thead><tr><th>Action</th><th>Owner</th><th>Target</th><th>Frequency</th><th>Status</th><th>Measure</th><th>Delete</th></tr></thead><tbody>
        @forelse($items as $item)
            <tr><td>{{ $item->action_title }}</td><td>{{ $item->owner_label ?: '—' }}</td><td>{{ optional($item->target_date)->format('d M Y') ?: '—' }}</td><td>{{ ucfirst(str_replace('_',' ',$item->frequency)) }}</td><td>{{ ucfirst($item->status) }}</td><td>{{ \Illuminate\Support\Str::limit($item->success_measure, 80) }}</td>
            <td><form method="POST" action="{{ route('focus-zone-retention-sustainment-actions.destroy', $item) }}" onsubmit="return confirm('Delete this action?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty <tr><td colspan="7" class="text-muted">No sustainment actions recorded.</td></tr> @endforelse
        </tbody></table></div>{{ $items->links() }}</div></div>
</div>
@endsection
