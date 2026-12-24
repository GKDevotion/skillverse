@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h1 class="h3 mb-1">Content management</h1><p class="text-muted mb-0">Create, review and publish learning content.</p></div>
        <a href="{{ route('admin.content.create') }}" class="btn btn-primary">Add content</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <form class="row g-2 mb-3">
        <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search title"></div>
        <div class="col-md-3"><select name="status" class="form-select"><option value="">All statuses</option>@foreach(['draft','review','published','archived'] as $s)<option @selected(request('status')===$s)>{{ $s }}</option>@endforeach</select></div>
        <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
    </form>
    <div class="table-responsive bg-white rounded shadow-sm">
        <table class="table align-middle mb-0"><thead><tr><th>Title</th><th>Type</th><th>Author</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse($items as $item)<tr><td>{{ $item->title }}</td><td>{{ ucfirst($item->type) }}</td><td>{{ $item->author?->name }}</td><td><span class="badge bg-light text-dark">{{ $item->status }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.content.edit',$item) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('admin.content.destroy',$item) }}" onsubmit="return confirm('Move this item to trash?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty<tr><td colspan="5" class="text-center text-muted py-4">No content items yet.</td></tr>@endforelse
        </tbody></table>
    </div><div class="mt-3">{{ $items->links() }}</div>
</div>
@endsection
