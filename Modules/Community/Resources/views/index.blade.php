@extends('layouts.public')

@section('content')
<section class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h2">SkillVerse Community</h1><p class="text-muted mb-0">Ask questions, share ideas and learn together.</p></div>
        @auth<a class="btn btn-primary" href="#new-topic">Start a discussion</a>@else<a class="btn btn-outline-primary" href="{{ route('login') }}">Sign in to post</a>@endauth
    </div>
    @auth
    <form id="new-topic" method="POST" action="{{ route('community.store') }}" class="card card-body mb-4">@csrf
        <h2 class="h5">Create a discussion</h2>
        <input class="form-control mb-2" name="title" maxlength="191" placeholder="Discussion title" required>
        <textarea class="form-control mb-2" name="body" rows="3" placeholder="What would you like to discuss?" required></textarea>
        <button class="btn btn-primary align-self-start">Publish discussion</button>
    </form>
    @endauth
    <div class="list-group">
        @forelse($topics as $topic)
            <a class="list-group-item list-group-item-action p-3" href="{{ route('community.show', $topic->slug) }}">
                <div class="d-flex justify-content-between gap-2"><strong>{{ $topic->title }}</strong>@if($topic->is_pinned)<span class="badge text-bg-light">Pinned</span>@endif</div>
                <p class="text-muted mb-1">{{ \Illuminate\Support\Str::limit($topic->body, 180) }}</p>
                <small class="text-muted">By {{ $topic->user->name ?? 'Member' }} · {{ $topic->created_at->diffForHumans() }} · {{ $topic->replies_count ?? $topic->replies()->count() }} replies</small>
            </a>
        @empty
            <div class="list-group-item text-muted">No discussions yet. Start the first one.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $topics->links() }}</div>
</section>
@endsection
