@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div><h1 class="h3 mb-1">Manage Learning Paths</h1><p class="text-muted mb-0">Create and publish structured course sequences.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.learning-paths.create') }}">Create Path</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>Path</th><th>Courses</th><th>Visibility</th><th></th></tr></thead><tbody>
        @forelse($paths as $path)
            <tr><td><strong>{{ $path->title }}</strong><div class="small text-muted">{{ $path->slug }}</div></td>
                <td>{{ $path->items_count }}</td><td><span class="badge {{ $path->is_published ? 'bg-success' : 'bg-secondary' }}">{{ $path->is_published ? 'Published' : 'Draft' }}</span></td>
                <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.learning-paths.edit', $path) }}">Edit</a></td></tr>
        @empty<tr><td colspan="4" class="text-muted">No learning paths created.</td></tr>@endforelse
        </tbody></table></div>{{ $paths->links() }}
</div>
@endsection
