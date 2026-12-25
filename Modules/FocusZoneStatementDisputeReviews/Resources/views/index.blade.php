@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Resolution Reviews</h1>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <div class="card"><div class="card-body">
        @forelse($reviews as $review)
            <div class="border-bottom py-3">
                <div class="d-flex justify-content-between flex-wrap">
                    <strong>Dispute #{{ $review->dispute_id }}</strong>
                    <span>{{ $review->reviewed_on?->format('d M Y') }}</span>
                </div>
                <div>Score: {{ $review->review_score }}/5 · {{ str_replace('_', ' ', ucfirst($review->quality_rating)) }}</div>
                @if($review->review_note)<p class="mb-0 mt-2">{{ $review->review_note }}</p>@endif
            </div>
        @empty
            <p class="text-muted mb-0">No resolution reviews have been submitted.</p>
        @endforelse
        {{ $reviews->links() }}
    </div></div>
</div>
@endsection
