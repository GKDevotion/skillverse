@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Improvement Action Plans</h1>
    <p class="text-muted">Turn improvement opportunities into owned, time-bound action plans.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.improvement-action-plans.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Action plan title</label><input class="form-control" name="title" maxlength="180" required></div>
                <div class="col-md-4"><label class="form-label">Related opportunity</label><select class="form-select" name="opportunity_id"><option value="">Not linked</option>@foreach($opportunities as $opportunity)<option value="{{ $opportunity->id }}">{{ $opportunity->title }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">Owner label</label><input class="form-control" name="owner_label" maxlength="120"></div>
                <div class="col-md-3"><label class="form-label">Start date</label><input class="form-control" type="date" name="start_date"></div>
                <div class="col-md-3"><label class="form-label">Due date</label><input class="form-control" type="date" name="due_date"></div>
                <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="planned">Planned</option><option value="in_progress">In progress</option><option value="blocked">Blocked</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select></div>
                <div class="col-md-12"><label class="form-label">Objective</label><textarea class="form-control" name="objective" rows="2"></textarea></div>
                <div class="col-md-12"><label class="form-label">Success criteria</label><textarea class="form-control" name="success_criteria" rows="2"></textarea></div>
            </div><button class="btn btn-primary mt-3">Create action plan</button>
        </form>
    </div></div>
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Action plan</th><th>Owner</th><th>Dates</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse($rows as $row)<tr><td><strong>{{ $row->title }}</strong><div class="small text-muted">{{ \Illuminate\Support\Str::limit($row->objective, 100) }}</div></td><td>{{ $row->owner_label ?: '—' }}</td><td>{{ $row->start_date ?: '—' }} → {{ $row->due_date ?: '—' }}</td><td>{{ ucwords(str_replace('_', ' ', $row->status)) }}</td><td><form method="POST" action="{{ route('focus-zone.retention.improvement-action-plans.destroy', $row->id) }}" onsubmit="return confirm('Delete this action plan?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty<tr><td colspan="5" class="text-center text-muted py-4">No action plans created.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $rows->links() }}</div></div>
</div>
@endsection
