@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:800px"><h2>Add Follow-up Resource</h2><p class="text-muted">Booking #{{ $session->id }}</p>
<form method="POST" action="{{ route('instructor.follow-up.store',$session->id) }}">@csrf
<div class="mb-3"><label class="form-label">Resource title</label><input name="title" class="form-control" maxlength="160" required value="{{ old('title') }}">@error('title')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label">Description</label><textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea></div>
<div class="mb-3"><label class="form-label">Resource URL</label><input type="url" name="resource_url" class="form-control" required value="{{ old('resource_url') }}" placeholder="https://...">@error('resource_url')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_visible" value="1" id="is_visible" checked><label class="form-check-label" for="is_visible">Visible to learner</label></div>
<button class="btn btn-primary">Add resource</button></form></div>
@endsection
