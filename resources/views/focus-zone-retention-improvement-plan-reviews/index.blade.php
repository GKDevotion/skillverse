@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Improvement Plan Reviews</h1>
    <p class="text-muted">Review action plan effectiveness and record decisions and recommendations.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.improvement-plan-reviews.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-5"><label class="form-label">Action plan</label><select class="form-select" name="action_plan_id" required><option value="">Choose plan</option>@foreach($plans as $plan)<option value="{{ $plan->id }}">{{ $plan->title }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">Reviewed on</label><input class="form-control" type="date" name="reviewed_on" value="{{ now()->toDateString() }}" required></div>
                <div class="col-md-2"><label class="form-label">Effectiveness %</label><input class="form-control" type="number" name="effectiveness_score" min="1" max="100"></div>
                <div class="col-md-2"><label class="form-label">Decision</label><select class="form-select" name="decision"><option value="continue">Continue</option><option value="adjust">Adjust</option><option value="escalate">Escalate</option><option value="complete">Complete</option></select></div>
                <div class="col-md-6"><label class="form-label">Findings</label><textarea class="form-control" name="findings" rows="3"></textarea></div>
                <div class="col-md-6"><label class="form-label">Recommendations</label><textarea class="form-control" name="recommendations" rows="3"></textarea></div>
            </div><button class="btn btn-primary mt-3" @if($plans->isEmpty()) disabled @endif>Save review</button>
            @if($plans->isEmpty())<div class="small text-muted mt-2">Create an action plan before recording a review.</div>@endif
        </form>
    </div></div>
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Date</th><th>Action plan</th><th>Score</th><th>Decision</th><th>Findings</th><th></th></tr></thead><tbody>
        @forelse($rows as $row)<tr><td>{{ $row->reviewed_on }}</td><td>{{ $row->plan_title }}</td><td>{{ $row->effectiveness_score === null ? '—' : $row->effectiveness_score.'%' }}</td><td>{{ ucfirst($row->decision) }}</td><td>{{ \Illuminate\Support\Str::limit($row->findings, 90) }}</td><td><form method="POST" action="{{ route('focus-zone.retention.improvement-plan-reviews.destroy', $row->id) }}" onsubmit="return confirm('Delete this review?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">No plan reviews recorded.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $rows->links() }}</div></div>
</div>
@endsection
