@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">Post-Closure Reviews</h1>
    <p class="text-muted">Evaluate whether completed retention milestones remain effective after closure.</p>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif

    <div class="card shadow-sm mb-4"><div class="card-body">
        <h2 class="h5">Add review</h2>
        <form method="POST" action="{{ route('focus-zone-retention-post-closure-reviews.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Review title</label><input class="form-control" name="review_title" maxlength="180" required></div>
                <div class="col-md-3"><label class="form-label">Milestone ID (optional)</label><input class="form-control" type="number" min="1" name="milestone_id"></div>
                <div class="col-md-3"><label class="form-label">Review date</label><input class="form-control" type="date" name="review_date"></div>
                <div class="col-md-3"><label class="form-label">Review type</label><select class="form-select" name="review_type">@foreach(['effectiveness','quality','compliance','sustainability','other'] as $v)<option value="{{ $v }}">{{ ucfirst($v) }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">Effectiveness (1–5)</label><input class="form-control" type="number" min="1" max="5" name="effectiveness_score"></div>
                <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="review_status">@foreach(['planned','in_progress','completed','deferred'] as $v)<option value="{{ $v }}">{{ ucfirst(str_replace('_',' ',$v)) }}</option>@endforeach</select></div>
                <div class="col-12"><label class="form-label">Findings</label><textarea class="form-control" name="findings" rows="2"></textarea></div>
                <div class="col-12"><label class="form-label">Recommended action</label><textarea class="form-control" name="recommended_action" rows="2"></textarea></div>
                <div class="col-12"><button class="btn btn-primary">Save review</button></div>
            </div>
        </form>
    </div></div>

    <div class="card shadow-sm"><div class="card-body"><div class="table-responsive">
        <table class="table table-striped align-middle"><thead><tr><th>Review</th><th>Type</th><th>Date</th><th>Score</th><th>Status</th><th>Findings</th><th>Delete</th></tr></thead><tbody>
        @forelse($items as $item)
            <tr><td>{{ $item->review_title }}</td><td>{{ ucfirst($item->review_type) }}</td><td>{{ optional($item->review_date)->format('d M Y') ?: '—' }}</td><td>{{ $item->effectiveness_score ?: '—' }}/5</td><td>{{ ucfirst(str_replace('_',' ',$item->review_status)) }}</td><td>{{ \Illuminate\Support\Str::limit($item->findings, 80) }}</td>
            <td><form method="POST" action="{{ route('focus-zone-retention-post-closure-reviews.destroy', $item) }}" onsubmit="return confirm('Delete this review?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty <tr><td colspan="7" class="text-muted">No reviews recorded.</td></tr> @endforelse
        </tbody></table></div>{{ $items->links() }}</div></div>
</div>
@endsection
