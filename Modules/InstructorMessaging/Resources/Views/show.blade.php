@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:900px">
    <h1 class="h4">{{ $thread->subject }}</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card mb-3"><div class="card-body">
    @foreach($messages as $message)
        <div class="border-bottom py-3"><div class="small text-muted">User #{{ $message->sender_id }} · {{ $message->created_at->format('d M Y H:i') }}</div><div>{!! nl2br(e($message->body)) !!}</div></div>
    @endforeach
    </div></div>
    @if($thread->status === 'open')
    <form method="POST" action="{{ route('instructor-messaging.reply', $thread->id) }}">@csrf
        <textarea class="form-control mb-2" name="body" rows="3" maxlength="5000" required></textarea>
        <button class="btn btn-primary">Send reply</button>
    </form>
    <form method="POST" action="{{ route('instructor-messaging.close', $thread->id) }}" class="mt-2">@csrf @method('PATCH')<button class="btn btn-outline-secondary">Close conversation</button></form>
    @else <p class="text-muted">This conversation is closed.</p>@endif
</div>
@endsection
