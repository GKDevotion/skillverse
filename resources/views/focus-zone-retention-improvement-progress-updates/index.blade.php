@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Improvement Progress Updates</h1>
    <p class="text-muted">Record dated progress, blockers and the next action for each plan.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.improvement-progress-updates.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-5"><label class="form-label">Action plan</label><select class="form-select" name="action_plan_id" required><option value="">Choose plan</option>@foreach($plans as $plan)<option value="{{ $plan->id }}">{{ $plan->title }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">Update date</label><input class="form-control" type="date" name="update_date" value="{{ now()->toDateString() }}" required></div>
                <div class="col-md-2"><label class="form-label">Progress %</label><input class="form-control" type="number" name="progress_percent" min="0" max="100"></div>
                <div class="col-md-2"><label class="form-label">Status</label><select class="form-select" name="status"><option value="in_progress">In progress</option><option value="blocked">Blocked</option><option value="completed">Completed</option><option value="on_hold">On hold</option></select></div>
                <div class="col-md-12"><label class="form-label">Update summary</label><textarea class="form-control" name="update_summary" rows="2" maxlength="5000" required></textarea></div>
                <div class="col-md-6"><label class="form-label">Blockers</label><textarea class="form-control" name="blockers" rows="2"></textarea></div>
                <div class="col-md-6"><label class="form-label">Next step</label><textarea class="form-control" name="next_step" rows="2"></textarea></div>
            </div><button class="btn btn-primary mt-3" @if($plans->isEmpty()) disabled @endif>Record update</button>
            @if($plans->isEmpty())<div class="small text-muted mt-2">Create an action plan before recording progress.</div>@endif
        </form>
    </div></div>
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Date</th><th>Action plan</th><th>Progress</th><th>Status</th><th>Update</th><th></th></tr></thead><tbody>
        @forelse($rows as $row)<tr><td>{{ $row->update_date }}</td><td>{{ $row->plan_title }}</td><td>{{ $row->progress_percent === null ? '—' : $row->progress_percent.'%' }}</td><td>{{ ucwords(str_replace('_', ' ', $row->status)) }}</td><td>{{ \Illuminate\Support\Str::limit($row->update_summary, 100) }}</td><td><form method="POST" action="{{ route('focus-zone.retention.improvement-progress-updates.destroy', $row->id) }}" onsubmit="return confirm('Delete this update?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">No progress updates yet.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $rows->links() }}</div></div>
</div>
@endsection
