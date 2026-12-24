@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <h1 class="h3 mb-0">Notifications</h1>
        <form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="btn btn-sm btn-outline-primary">Mark all as read</button></form>
    </div>
    <div class="list-group mb-5">
        @forelse($notifications as $notification)
            <div class="list-group-item {{ $notification->read_at ? '' : 'list-group-item-light' }}">
                <div class="d-flex justify-content-between gap-3">
                    <div><strong>{{ $notification->title }}</strong><p class="mb-1">{{ $notification->message }}</p><small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small></div>
                    @if(!$notification->read_at)
                    <form method="POST" action="{{ route('notifications.read', $notification) }}">@csrf<button class="btn btn-sm btn-outline-secondary">Read</button></form>
                    @endif
                </div>
            </div>
        @empty
            <div class="list-group-item text-muted">You are all caught up.</div>
        @endforelse
    </div>
    {{ $notifications->links() }}

    <h2 class="h5">In-app notification preferences</h2>
    <p class="small text-muted">Preferences apply to notification types already configured by the platform.</p>
    <form method="POST" action="{{ route('notifications.preferences') }}" class="card card-body">@csrf
        @forelse($preferences as $type => $preference)
            <label class="form-check mb-2"><input class="form-check-input" type="checkbox" name="preferences[{{ $type }}]" value="1" {{ $preference->enabled ? 'checked' : '' }}> <span class="form-check-label">{{ str_replace(['_', '.'], ' ', ucfirst($type)) }}</span></label>
        @empty
            <p class="small text-muted">No notification types have been configured for your account yet.</p>
        @endforelse
        @if($preferences->isNotEmpty())<button class="btn btn-primary align-self-start mt-2">Save preferences</button>@endif
    </form>
</div>
@endsection
