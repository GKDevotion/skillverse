@extends('layouts.public')

@section('content')
<section class="container py-5" style="max-width:900px">
    <a href="{{ route('events.index') }}" class="small">← All events</a>
    <span class="badge text-bg-light d-block mt-3">{{ ucfirst($event->event_type) }}</span>
    <h1 class="display-6 mt-2">{{ $event->title }}</h1>
    <p class="lead text-muted">{{ $event->summary }}</p>
    <p><strong>Starts:</strong> {{ $event->starts_at->timezone($event->timezone)->format('d M Y, h:i A') }} ({{ $event->timezone }})</p>
    <p><strong>Ends:</strong> {{ $event->ends_at->timezone($event->timezone)->format('d M Y, h:i A') }} ({{ $event->timezone }})</p>
    <div class="my-4">{!! nl2br(e($event->description)) !!}</div>
    @auth
        @if($isRegistered)
            <a class="btn btn-primary" href="{{ route('events.join', $event->slug) }}">Join session</a>
            <p class="small text-muted mt-2">The session link becomes available 30 minutes before the start.</p>
        @else
            <form method="POST" action="{{ route('events.register', $event->slug) }}">@csrf<button class="btn btn-primary">Register for free</button></form>
        @endif
    @else
        <a class="btn btn-primary" href="{{ route('login') }}">Sign in to register</a>
    @endauth
</section>
@endsection
