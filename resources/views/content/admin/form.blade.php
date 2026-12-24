@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width:1000px">
    <h1 class="h3 mb-4">{{ $item->exists ? 'Edit content' : 'Create content' }}</h1>
    <form method="POST" action="{{ $item->exists ? route('admin.content.update',$item) : route('admin.content.store') }}">
        @csrf @if($item->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Title</label><input name="title" class="form-control" required maxlength="191" value="{{ old('title',$item->title) }}">@error('title')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label">Slug (optional)</label><input name="slug" class="form-control" value="{{ old('slug',$item->slug) }}"></div>
            <div class="col-md-4"><label class="form-label">Category</label><select name="category_id" class="form-select"><option value="">Choose category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$item->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label">Type</label><select name="type" class="form-select">@foreach(['article','lesson','resource','video'] as $v)<option value="{{ $v }}" @selected(old('type',$item->type)===$v)>{{ ucfirst($v) }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['draft','review','published','archived'] as $v)<option value="{{ $v }}" @selected(old('status',$item->status)===$v)>{{ ucfirst($v) }}</option>@endforeach</select></div>
            <div class="col-md-12"><label class="form-label">Short description</label><textarea name="excerpt" rows="2" maxlength="500" class="form-control">{{ old('excerpt',$item->excerpt) }}</textarea></div>
            <div class="col-md-12"><label class="form-label">Body</label><textarea name="body" rows="14" class="form-control">{{ old('body',$item->body) }}</textarea></div>
            <div class="col-md-4"><label class="form-label">Reading time (minutes)</label><input type="number" min="0" max="600" name="reading_minutes" class="form-control" value="{{ old('reading_minutes',$item->reading_minutes ?? 0) }}"></div>
        </div>
        <div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Save content</button><a href="{{ route('admin.content.index') }}" class="btn btn-light">Cancel</a></div>
    </form>
</div>
@endsection
