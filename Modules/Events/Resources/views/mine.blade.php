@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-4">My events</h1>
    @forelse($registrations as $registration)
        <div class="card mb-3"><div class="card-body d-flex flex-wrap justify-content-between gap-3">
            <div><h2 class="h5">{{ $registration->event->title }}</h2><p class="text-muted mb-0">{{ $registration->event->starts_at->format('d M Y, h:i A') }}</p></div>
            <a class="btn btn-outline-primary align-self-center" href="{{ route('events.show', $registration->event->slug) }}">Open event</a>
        </div></div>
    @empty
        <p class="text-muted">You have not registered for any events.</p>
    @endforelse
    {{ $registrations->links() }}
</div>
@endsection
