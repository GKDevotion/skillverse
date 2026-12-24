@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:850px">
    <a href="{{ route('admin.announcements.index') }}">&larr; Announcements</a>
    <h1 class="h3 mt-3">{{ $announcement->exists?'Edit Announcement':'Create Announcement' }}</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" class="card card-body" action="{{ $announcement->exists?route('admin.announcements.update',$announcement):route('admin.announcements.store') }}">
        @csrf @if($announcement->exists)@method('PUT')@endif
        <label class="form-label">Title</label><input class="form-control mb-3" name="title" maxlength="191" required value="{{ old('title',$announcement->title) }}">
        <label class="form-label">Summary</label><textarea class="form-control mb-3" name="summary" rows="2">{{ old('summary',$announcement->summary) }}</textarea>
        <label class="form-label">Message</label><textarea class="form-control mb-3" name="body" rows="7" required>{{ old('body',$announcement->body) }}</textarea>
        <div class="row"><div class="col-md-4 mb-3"><label class="form-label">Audience</label><select class="form-select" name="audience">@foreach(['all'=>'Everyone','members'=>'Signed-in members'] as $v=>$label)<option value="{{ $v }}" @selected(old('audience',$announcement->audience)===$v)>{{ $label }}</option>@endforeach</select></div>
        <div class="col-md-4 mb-3"><label class="form-label">Status</label><select class="form-select" name="status">@foreach(['draft','published','archived'] as $v)<option value="{{ $v }}" @selected(old('status',$announcement->status ?: 'draft')===$v)>{{ ucfirst($v) }}</option>@endforeach</select></div>
        <div class="col-md-4 mb-3"><label class="form-label">Starts at</label><input class="form-control" type="datetime-local" name="starts_at" value="{{ old('starts_at',$announcement->starts_at?->format('Y-m-d\TH:i')) }}"></div></div>
        <label class="form-label">Ends at (optional)</label><input class="form-control mb-3" type="datetime-local" name="ends_at" value="{{ old('ends_at',$announcement->ends_at?->format('Y-m-d\TH:i')) }}">
        <button class="btn btn-primary">Save Announcement</button>
    </form>
    @if($announcement->exists)<form class="mt-3" method="POST" action="{{ route('admin.announcements.destroy',$announcement) }}" onsubmit="return confirm('Delete this announcement?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Delete</button></form>@endif
</div>
@endsection
