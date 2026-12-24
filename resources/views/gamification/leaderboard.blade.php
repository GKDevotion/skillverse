@extends('layouts.public')
@section('content')
<section class="container py-5" style="max-width:850px">
    <p class="small text-uppercase text-muted mb-1">Community progress</p><h1 class="h2 mb-4">Learning leaderboard</h1>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th style="width:70px">Rank</th><th>Learner</th><th class="text-end">Points</th></tr></thead><tbody>
        @forelse($leaders as $leader)<tr><td>{{ $loop->iteration }}</td><td>{{ $leader->user?->name ?? 'Learner' }}</td><td class="text-end fw-semibold">{{ number_format($leader->points_total) }}</td></tr>
        @empty<tr><td colspan="3" class="text-center text-muted py-4">No points earned yet.</td></tr>@endforelse
        </tbody></table></div></div>
</section>
@endsection
