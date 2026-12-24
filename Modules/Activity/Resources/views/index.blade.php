@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3">My Activity</h1><p class="text-muted">A private timeline of learning actions recorded by enabled platform modules.</p>
    <div class="card border-0 shadow-sm"><div class="list-group list-group-flush">
        @forelse($activities as $event)
            <div class="list-group-item p-3"><div class="d-flex justify-content-between gap-3"><strong>{{ $event->title }}</strong><small class="text-muted text-nowrap">{{ $event->created_at->diffForHumans() }}</small></div>
                @if($event->description)<p class="mb-1">{{ $event->description }}</p>@endif
                <small class="text-muted">{{ str($event->event_type)->replace('_', ' ')->title() }}</small>
            </div>
        @empty <div class="list-group-item text-muted">No activity has been recorded yet. Other modules must call ActivityLogger to add events.</div>@endforelse
    </div></div>
    <div class="mt-3">{{ $activities->links() }}</div>
</div>
@endsection
