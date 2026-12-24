@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between mb-3"><h1 class="h3">Manage Announcements</h1><a class="btn btn-primary" href="{{ route('admin.announcements.create') }}">New Announcement</a></div>
    @forelse($announcements as $item)
        <div class="card mb-2"><div class="card-body d-flex justify-content-between align-items-center">
            <div><strong>{{ $item->title }}</strong><div class="small text-muted">{{ ucfirst($item->status) }} · {{ ucfirst($item->audience) }}</div></div>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.announcements.edit',$item) }}">Edit</a>
        </div></div>
    @empty<div class="alert alert-light border">No announcements created.</div>@endforelse
    {{ $announcements->links() }}
</div>
@endsection
