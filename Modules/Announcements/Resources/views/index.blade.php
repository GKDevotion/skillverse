@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:900px">
    <h1 class="h3 mb-4">Announcements</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @forelse($announcements as $announcement)
        <article class="card mb-3"><div class="card-body">
            <div class="d-flex justify-content-between"><h2 class="h5">{{ $announcement->title }}</h2><small class="text-muted">{{ $announcement->created_at->format('d M Y') }}</small></div>
            @if($announcement->summary)<p class="text-muted">{{ $announcement->summary }}</p>@endif
            <div>{{ $announcement->body }}</div>
            @auth
                @if(in_array($announcement->id,$readIds))
                    <span class="badge bg-success mt-3">Read</span>
                @else
                    <form method="POST" action="{{ route('announcements.read',$announcement) }}" class="mt-3">@csrf<button class="btn btn-sm btn-outline-primary">Mark as read</button></form>
                @endif
            @endauth
        </div></article>
    @empty<div class="alert alert-light border">There are no current announcements.</div>@endforelse
    {{ $announcements->links() }}
</div>
@endsection
