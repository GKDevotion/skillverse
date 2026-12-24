@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h1 class="h3 mb-1">My Saved Items</h1><p class="text-muted mb-0">Keep useful learning resources in one place.</p></div>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @forelse($items as $item)
        <div class="card mb-2"><div class="card-body d-flex justify-content-between align-items-center">
            <div><span class="badge bg-secondary text-capitalize">{{ $item->item_type }}</span>
                <span class="ms-2">{{ $item->label ?: ucfirst($item->item_type).' #'.$item->item_id }}</span>
            </div>
            <form method="POST" action="{{ route('bookmarks.destroy', $item) }}">@csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger" type="submit">Remove</button>
            </form>
        </div></div>
    @empty
        <div class="alert alert-light border">You have not saved any items yet.</div>
    @endforelse
    {{ $items->links() }}
</div>
@endsection
