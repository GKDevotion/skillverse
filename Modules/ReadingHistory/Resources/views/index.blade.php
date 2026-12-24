@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h3 mb-0">My reading & learning history</h1><span class="text-muted small">Latest 25 per page</span></div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        @forelse($views as $view)
            <div class="d-flex justify-content-between border-bottom py-3 gap-3">
                <div><span class="badge bg-light text-dark">{{ ucfirst($view->content_type) }}</span><span class="ms-2">Content #{{ $view->content_id }}</span></div>
                <time class="text-muted small">{{ $view->viewed_at?->timezone(auth()->user()->timezone ?? config('app.timezone'))->format('d M Y, h:i A') }}</time>
            </div>
        @empty
            <p class="text-muted mb-0">Your history will appear here as you explore SkillVerse content.</p>
        @endforelse
        <div class="mt-3">{{ $views->links() }}</div>
    </div></div>
</div>
@endsection
