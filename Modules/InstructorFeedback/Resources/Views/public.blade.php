@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3">Instructor reviews</h1>
    <p class="lead">{{ number_format((float) ($summary->average_rating ?? 0), 1) }} / 5 from {{ $summary->total_reviews ?? 0 }} public reviews</p>
    @forelse($reviews as $review)
        <div class="card mb-3"><div class="card-body"><div class="fw-semibold">{{ $review->rating }} / 5</div><p class="mb-0">{{ $review->feedback ?: 'Rating submitted without a comment.' }}</p><small class="text-muted">{{ $review->created_at->format('d M Y') }}</small></div></div>
    @empty <p>No public reviews are available.</p> @endforelse
    {{ $reviews->links() }}
</div>
@endsection
