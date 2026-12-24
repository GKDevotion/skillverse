@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:900px">
    <a href="{{ route('admin.learning-paths.index') }}" class="text-decoration-none">&larr; Learning paths</a>
    <h1 class="h3 mt-3">{{ $path->exists ? 'Edit Learning Path' : 'Create Learning Path' }}</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form class="card card-body mb-4" method="POST" action="{{ $path->exists ? route('admin.learning-paths.update', $path) : route('admin.learning-paths.store') }}">
        @csrf @if($path->exists)@method('PUT')@endif
        <label class="form-label">Title</label><input class="form-control mb-3" name="title" maxlength="191" required value="{{ old('title', $path->title) }}">
        <label class="form-label">Description</label><textarea class="form-control mb-3" name="description" rows="4">{{ old('description', $path->description) }}</textarea>
        <label class="form-label">Level</label><select class="form-select mb-3" name="level">
            @foreach(['all'=>'All levels','beginner'=>'Beginner','intermediate'=>'Intermediate','advanced'=>'Advanced'] as $value=>$label)
                <option value="{{ $value }}" @selected(old('level', $path->level ?: 'all') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_published" value="1" id="is_published" @checked(old('is_published', $path->is_published))><label class="form-check-label" for="is_published">Publish this path</label></div>
        <button class="btn btn-primary" type="submit">Save Learning Path</button>
    </form>
    @if($path->exists)
        <div class="card"><div class="card-header fw-semibold">Course sequence</div><div class="card-body">
            <form method="POST" action="{{ route('admin.learning-paths.courses.store', $path) }}" class="row g-2 mb-3">
                @csrf<div class="col-sm-5"><input class="form-control" type="number" min="1" name="course_id" placeholder="Existing course ID" required></div>
                <div class="col-sm-4"><input class="form-control" type="number" min="0" name="sort_order" placeholder="Order (0 first)"></div>
                <div class="col-sm-3"><button class="btn btn-outline-primary w-100">Add course</button></div>
            </form>
            @forelse($path->items as $item)
                <div class="d-flex justify-content-between border-bottom py-2"><span>Course #{{ $item->course_id }} <small class="text-muted">· order {{ $item->sort_order }}</small></span>
                    <form method="POST" action="{{ route('admin.learning-paths.courses.destroy', [$path, $item]) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form></div>
            @empty<p class="text-muted mb-0">No course references added.</p>@endforelse
        </div></div>
        <form method="POST" action="{{ route('admin.learning-paths.destroy', $path) }}" class="mt-3" onsubmit="return confirm('Delete this learning path?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Delete path</button></form>
    @endif
</div>
@endsection
