@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:900px">
    <h1 class="h3">Course Reviews</h1>
    <p class="text-muted">Course #{{ $courseId }} · {{ $average ? number_format($average, 1).' / 5 average' : 'No approved ratings yet' }}</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @auth
    <form method="POST" action="{{ route('courses.reviews.store', $courseId) }}" class="card card-body mb-4">
        @csrf <h2 class="h5">Share your feedback</h2>
        <label class="form-label">Rating</label><select class="form-select mb-2" name="rating" required>@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }} / 5</option>@endfor</select>
        <label class="form-label">Title (optional)</label><input class="form-control mb-2" name="title" maxlength="191">
        <label class="form-label">Review (optional)</label><textarea class="form-control mb-3" name="review" rows="3" maxlength="5000"></textarea>
        <button class="btn btn-primary">Submit Review</button>
    </form>
    @endauth
    @forelse($reviews as $item)
        <div class="border-bottom py-3"><div class="d-flex justify-content-between"><strong>{{ $item->title ?: 'Learner review' }}</strong><span>{{ $item->rating }} / 5</span></div>
            <small class="text-muted">{{ $item->user->name ?? 'Learner' }} · {{ $item->created_at->format('d M Y') }}</small>
            @if($item->review)<p class="mt-2 mb-0">{{ $item->review }}</p>@endif
        </div>
    @empty<p class="text-muted">No approved reviews yet.</p>@endforelse
    {{ $reviews->links() }}
</div>
@endsection
