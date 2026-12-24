@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">My Resource Collections</h1>
    <p class="text-muted">Organise useful learning resources into your own lists.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <form method="POST" action="{{ route('resource-collections.store') }}">@csrf
            <div class="row g-2"><div class="col-md-4"><input class="form-control" name="name" maxlength="140" placeholder="Collection name" required></div>
            <div class="col-md-5"><input class="form-control" name="description" maxlength="2000" placeholder="Description (optional)"></div>
            <div class="col-md-2"><select class="form-select" name="is_public"><option value="0">Private</option><option value="1">Public</option></select></div>
            <div class="col-md-1"><button class="btn btn-primary w-100">Add</button></div></div>
        </form>
    </div></div>
    <div class="row g-3">
        @forelse($collections as $collection)
        <div class="col-md-6"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="d-flex justify-content-between"><h2 class="h5">{{ $collection->name }}</h2><span class="badge {{ $collection->is_public ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $collection->is_public ? 'Public' : 'Private' }}</span></div>
            <p class="text-muted">{{ $collection->description }}</p>
            <ul class="small">@forelse($collection->items as $item)<li>{{ $item->label ?: ucfirst($item->resource_type).' #'.$item->resource_id }}</li>@empty<li>No resources added yet.</li>@endforelse</ul>
            <form method="POST" action="{{ route('resource-collections.items.store', $collection) }}" class="border-top pt-3">@csrf
                <div class="row g-2"><div class="col-4"><select class="form-select form-select-sm" name="resource_type"><option value="course">Course</option><option value="article">Article</option><option value="event">Event</option><option value="challenge">Challenge</option></select></div>
                <div class="col-3"><input class="form-control form-control-sm" type="number" min="1" name="resource_id" placeholder="ID" required></div>
                <div class="col-5"><input class="form-control form-control-sm" name="label" maxlength="180" placeholder="Label"></div></div>
                <button class="btn btn-sm btn-outline-primary mt-2">Add resource</button>
            </form>
            <form method="POST" action="{{ route('resource-collections.destroy', $collection) }}" class="mt-2" onsubmit="return confirm('Delete this collection?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete collection</button></form>
        </div></div></div>
        @empty <div class="col-12"><div class="alert alert-light border">Create your first collection.</div></div>@endforelse
    </div>
    <div class="mt-3">{{ $collections->links() }}</div>
</div>
@endsection
