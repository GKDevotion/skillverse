@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Continuous Improvement Opportunities</h1>
    <p class="text-muted">Capture and prioritize practical improvements to sustain outcomes.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.improvement-opportunities.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-5"><label class="form-label">Title</label><input class="form-control" name="title" maxlength="180" required></div>
                <div class="col-md-2"><label class="form-label">Priority</label><select class="form-select" name="priority"><option>low</option><option selected>medium</option><option>high</option><option>critical</option></select></div>
                <div class="col-md-2"><label class="form-label">Status</label><select class="form-select" name="status"><option value="identified">Identified</option><option value="planned">Planned</option><option value="in_progress">In progress</option><option value="implemented">Implemented</option><option value="deferred">Deferred</option><option value="rejected">Rejected</option></select></div>
                <div class="col-md-3"><label class="form-label">Target date</label><input class="form-control" type="date" name="target_date"></div>
                <div class="col-md-4"><label class="form-label">Owner label</label><input class="form-control" name="owner_label" maxlength="120"></div>
                <div class="col-md-8"><label class="form-label">Expected benefit</label><input class="form-control" name="expected_benefit" maxlength="3000"></div>
                <div class="col-md-6"><label class="form-label">Opportunity details</label><textarea class="form-control" name="opportunity" rows="2"></textarea></div>
                <div class="col-md-6"><label class="form-label">Outcome notes</label><textarea class="form-control" name="outcome_notes" rows="2"></textarea></div>
            </div><button class="btn btn-primary mt-3">Add opportunity</button>
        </form>
    </div></div>
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Opportunity</th><th>Priority</th><th>Status</th><th>Target</th><th>Owner</th><th></th></tr></thead><tbody>
        @forelse($rows as $row)<tr><td><strong>{{ $row->title }}</strong><div class="small text-muted">{{ \Illuminate\Support\Str::limit($row->expected_benefit, 100) }}</div></td><td>{{ ucfirst($row->priority) }}</td><td>{{ ucwords(str_replace('_', ' ', $row->status)) }}</td><td>{{ $row->target_date ?: '—' }}</td><td>{{ $row->owner_label ?: '—' }}</td><td><form method="POST" action="{{ route('focus-zone.retention.improvement-opportunities.destroy', $row->id) }}" onsubmit="return confirm('Delete this opportunity?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">No improvement opportunities yet.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $rows->links() }}</div></div>
</div>
@endsection
