@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3">Sustainment Review Log</h1>
    <p class="text-muted">Record periodic decisions and the next steps needed to keep outcomes on track.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.sustainment.reviews.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-5"><label class="form-label">Review title</label><input class="form-control" name="review_title" maxlength="180" required></div>
                <div class="col-md-3"><label class="form-label">Reviewed on</label><input class="form-control" type="date" name="reviewed_on" value="{{ now()->toDateString() }}" required></div>
                <div class="col-md-2"><label class="form-label">Health score</label><input class="form-control" type="number" name="health_score" min="1" max="100"></div>
                <div class="col-md-2"><label class="form-label">Decision</label><select class="form-select" name="decision"><option value="continue">Continue</option><option value="adjust">Adjust</option><option value="escalate">Escalate</option><option value="close">Close</option></select></div>
                <div class="col-md-6"><label class="form-label">Observations</label><textarea class="form-control" name="observations" rows="3"></textarea></div>
                <div class="col-md-6"><label class="form-label">Next steps</label><textarea class="form-control" name="next_steps" rows="3"></textarea></div>
            </div><button class="btn btn-primary mt-3">Save review</button>
        </form>
    </div></div>
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Date</th><th>Review</th><th>Score</th><th>Decision</th><th>Next steps</th><th></th></tr></thead><tbody>
        @forelse($rows as $row)<tr><td>{{ $row->reviewed_on }}</td><td>{{ $row->review_title }}</td><td>{{ $row->health_score ?? '—' }}</td><td>{{ ucfirst($row->decision) }}</td><td>{{ \Illuminate\Support\Str::limit($row->next_steps, 90) }}</td><td><form method="POST" action="{{ route('focus-zone.retention.sustainment.reviews.destroy', $row->id) }}" onsubmit="return confirm('Delete this review?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">No reviews recorded.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $rows->links() }}</div></div>
</div>
@endsection
