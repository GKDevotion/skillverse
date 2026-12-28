@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">Sustainment Checkpoints</h1>
    <p class="text-muted">Schedule periodic checks to confirm that closed milestone outcomes remain on track.</p>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <div class="card shadow-sm mb-4"><div class="card-body">
        <h2 class="h5">Add checkpoint</h2>
        <form method="POST" action="{{ route('focus-zone-retention-sustainment-checkpoints.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Checkpoint title</label><input class="form-control" name="checkpoint_title" maxlength="180" required></div>
                <div class="col-md-3"><label class="form-label">Milestone ID (optional)</label><input class="form-control" type="number" min="1" name="milestone_id"></div>
                <div class="col-md-3"><label class="form-label">Scheduled for</label><input class="form-control" type="date" name="scheduled_for"></div>
                <div class="col-md-3"><label class="form-label">Type</label><select class="form-select" name="checkpoint_type">@foreach(['progress','quality','risk','compliance','outcome','other'] as $v)<option value="{{ $v }}">{{ ucfirst($v) }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status">@foreach(['scheduled','completed','missed','rescheduled'] as $v)<option value="{{ $v }}">{{ ucfirst($v) }}</option>@endforeach</select></div>
                <div class="col-12"><label class="form-label">Observation</label><textarea class="form-control" name="observation" rows="2"></textarea></div>
                <div class="col-12"><label class="form-label">Next step</label><textarea class="form-control" name="next_step" rows="2"></textarea></div>
                <div class="col-12"><button class="btn btn-primary">Save checkpoint</button></div>
            </div>
        </form>
    </div></div>
    <div class="card shadow-sm"><div class="card-body"><div class="table-responsive">
        <table class="table table-striped align-middle"><thead><tr><th>Checkpoint</th><th>Type</th><th>Scheduled</th><th>Completed</th><th>Status</th><th>Observation</th><th>Delete</th></tr></thead><tbody>
        @forelse($items as $item)
        <tr><td>{{ $item->checkpoint_title }}</td><td>{{ ucfirst($item->checkpoint_type) }}</td><td>{{ optional($item->scheduled_for)->format('d M Y') ?: '—' }}</td><td>{{ optional($item->completed_on)->format('d M Y') ?: '—' }}</td><td>{{ ucfirst($item->status) }}</td><td>{{ \Illuminate\Support\Str::limit($item->observation, 80) }}</td>
        <td><form method="POST" action="{{ route('focus-zone-retention-sustainment-checkpoints.destroy', $item) }}" onsubmit="return confirm('Delete this checkpoint?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty <tr><td colspan="7" class="text-muted">No checkpoints recorded.</td></tr> @endforelse
        </tbody></table></div>{{ $items->links() }}</div></div>
</div>
@endsection
