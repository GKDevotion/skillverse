@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3">My session feedback</h1>
    <div class="row g-3 my-3">
        <div class="col-md-6"><div class="card"><div class="card-body"><div class="text-muted">Average rating</div><div class="display-5">{{ number_format((float) ($summary->average_rating ?? 0), 1) }} / 5</div></div></div></div>
        <div class="col-md-6"><div class="card"><div class="card-body"><div class="text-muted">Total reviews</div><div class="display-5">{{ $summary->total_reviews ?? 0 }}</div></div></div></div>
    </div>
    <h2 class="h5">Rating distribution</h2>
    @for($rating=5;$rating>=1;$rating--)
        @php($count = (int) ($distribution[$rating] ?? 0))
        <div class="d-flex align-items-center gap-2 mb-2"><span style="width:55px">{{ $rating }} star</span><div class="progress flex-grow-1" style="height:10px"><div class="progress-bar" style="width:{{ ($summary->total_reviews ?? 0) ? ($count / $summary->total_reviews) * 100 : 0 }}%"></div></div><span>{{ $count }}</span></div>
    @endfor
    <h2 class="h5 mt-4">Recent feedback</h2>
    @forelse($reviews as $review)
        <div class="card mb-2"><div class="card-body"><div class="fw-semibold">{{ $review->rating }} / 5 · {{ $review->is_public ? 'Public' : 'Private' }}</div><p class="mb-1">{{ $review->feedback ?: 'No written comment.' }}</p><small class="text-muted">{{ $review->created_at->format('d M Y') }}</small></div></div>
    @empty <p>No feedback received yet.</p> @endforelse
    {{ $reviews->links() }}
</div>
@endsection
