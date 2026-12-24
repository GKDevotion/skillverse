@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h3">Instructor messages</h1>
<div class="list-group">
@forelse($conversations as $conversation)
<a class="list-group-item list-group-item-action" href="{{ route('instructor-messaging.show', $conversation->id) }}">
<strong>{{ $conversation->subject }}</strong> <span class="badge bg-secondary">{{ $conversation->status }}</span>
<div class="small text-muted">Learner #{{ $conversation->learner_id }} · Instructor #{{ $conversation->instructor_id }}</div>
</a>
@empty <p>No conversations yet.</p>@endforelse
</div>{{ $conversations->links() }}</div>
@endsection
