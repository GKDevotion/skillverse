@extends('layouts.public')

@section('content')
<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h1 class="h2">Upcoming learning events</h1><p class="text-muted mb-0">Join live sessions, webinars and workshops.</p></div>
    </div>
    <div class="row g-4">
        @forelse($events as $event)
            <div class="col-md-6 col-lg-4">
                <article class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <span class="badge text-bg-light">{{ ucfirst($event->event_type) }}</span>
                        <h2 class="h5 mt-3"><a class="text-decoration-none" href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a></h2>
                        <p class="text-muted">{{ $event->summary }}</p>
                        <p class="small mb-3">{{ $event->starts_at->timezone($event->timezone)->format('d M Y, h:i A') }} ({{ $event->timezone }})</p>
                        <a class="btn btn-outline-primary" href="{{ route('events.show', $event->slug) }}">View event</a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><p class="text-muted">No upcoming events are published yet.</p></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $events->links() }}</div>
</section>
@endsection
