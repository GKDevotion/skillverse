@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h3 class="mb-3">Retention Review Completion</h3>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention-review-completion.store') }}" class="row g-3">
            @csrf
            <div class="col-md-3"><label class="form-label">Archive ID</label><input class="form-control" type="number" min="1" name="archive_id" required></div>
            <div class="col-md-3"><label class="form-label">Review date</label><input class="form-control" type="date" name="reviewed_on" value="{{ now()->toDateString() }}" required></div>
            <div class="col-md-3"><label class="form-label">Outcome</label><select class="form-select" name="outcome" required><option value="retain">Retain</option><option value="eligible_for_disposal">Eligible for disposal review</option><option value="legal_review_required">Legal review required</option><option value="update_policy">Update policy</option></select></div>
            <div class="col-md-3"><label class="form-label">Next review date</label><input class="form-control" type="date" name="next_review_on"></div>
            <div class="col-12"><label class="form-label">Findings</label><textarea class="form-control" name="findings" rows="3"></textarea></div>
            <div class="col-12"><button class="btn btn-primary">Record review</button></div>
        </form>
    </div></div>
    <div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Archive</th><th>Reviewed</th><th>Outcome</th><th>Next review</th><th>Findings</th></tr></thead><tbody>
    @forelse($reviews as $review)<tr><td>{{ $review->archive_id }}</td><td>{{ $review->reviewed_on?->format('d M Y') }}</td><td>{{ str_replace('_',' ',ucfirst($review->outcome)) }}</td><td>{{ $review->next_review_on?->format('d M Y') ?? '—' }}</td><td>{{ $review->findings }}</td></tr>
    @empty<tr><td colspan="5" class="text-center">No completed reviews.</td></tr>@endforelse
    </tbody></table></div>{{ $reviews->links() }}
</div>
@endsection
