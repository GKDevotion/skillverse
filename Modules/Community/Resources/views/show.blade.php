@extends('layouts.public')

@section('content')
<section class="container py-5" style="max-width:900px">
    <a href="{{ route('community.index') }}">← Community</a>
    <h1 class="h2 mt-3">{{ $topic->title }}</h1>
    <p class="small text-muted">Posted by {{ $topic->user->name ?? 'Member' }} · {{ $topic->created_at->diffForHumans() }} · {{ $topic->views_count }} views</p>
    <div class="card card-body mb-4">{!! nl2br(e($topic->body)) !!}</div>
    @auth
    <form method="POST" action="{{ route('community.report') }}" class="mb-4 d-flex flex-wrap gap-2 align-items-center">
        @csrf<input type="hidden" name="type" value="topic"><input type="hidden" name="id" value="{{ $topic->id }}">
        <select class="form-select" name="reason" required style="max-width:190px"><option value="">Report reason</option><option value="spam">Spam</option><option value="harassment">Harassment</option><option value="misinformation">Misinformation</option><option value="other">Other</option></select>
        <button class="btn btn-sm btn-outline-secondary">Report discussion</button>
    </form>
    @endauth
    <h2 class="h4">Replies</h2>
    @foreach($replies as $reply)
        <div class="border rounded p-3 mb-3"><strong>{{ $reply->user->name ?? 'Member' }}</strong><p class="mb-0 mt-2">{!! nl2br(e($reply->body)) !!}</p></div>
    @endforeach
    {{ $replies->links() }}
    @auth
    <form method="POST" action="{{ route('community.replies.store', $topic->slug) }}" class="card card-body mt-4">@csrf
        <label class="form-label" for="reply-body">Add your reply</label><textarea id="reply-body" class="form-control mb-3" name="body" rows="3" required></textarea>
        <button class="btn btn-primary align-self-start">Post reply</button>
    </form>
    @else
    <p><a href="{{ route('login') }}">Sign in</a> to reply.</p>
    @endauth
</section>
@endsection
