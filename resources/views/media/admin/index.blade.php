@extends('layouts.app')
@section('content')
<div class="container-fluid py-4">
    <div class="mb-4"><h1 class="h3 mb-1">Media library</h1><p class="text-muted mb-0">Upload and manage approved content assets.</p></div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="row g-3 align-items-end">
            @csrf
            <div class="col-lg-6"><label class="form-label">Choose files (up to 10, max 10 MB each)</label><input type="file" name="files[]" class="form-control" multiple required accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx"></div>
            <div class="col-lg-3"><label class="form-label">Visibility</label><select name="visibility" class="form-select"><option value="public">Public</option><option value="private">Private (not publicly linked)</option></select></div>
            <div class="col-lg-3"><button class="btn btn-primary w-100">Upload media</button></div>
        </form>
    </div></div>
    <form class="mb-3"><div class="input-group" style="max-width:420px"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search filename"><button class="btn btn-outline-secondary">Search</button></div></form>
    <div class="row g-3">
    @forelse($assets as $asset)
        <div class="col-sm-6 col-lg-3"><div class="card h-100 border-0 shadow-sm"><div class="card-body">
            @if(str_starts_with($asset->mime_type,'image/') && $asset->visibility==='public')<img src="{{ $asset->url }}" alt="{{ $asset->original_name }}" class="w-100 rounded mb-3" style="height:140px;object-fit:cover">@else<div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height:140px"><span class="text-muted">{{ strtoupper(pathinfo($asset->original_name,PATHINFO_EXTENSION)) }}</span></div>@endif
            <div class="fw-semibold text-break">{{ $asset->original_name }}</div><div class="small text-muted">{{ $asset->size_label }} · {{ $asset->visibility }}</div>
            @if($asset->url)<button type="button" class="btn btn-sm btn-outline-secondary mt-3" onclick="navigator.clipboard.writeText(@js($asset->url))">Copy URL</button>@endif
            <form method="POST" action="{{ route('admin.media.destroy',$asset) }}" class="d-inline" onsubmit="return confirm('Delete this file?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger mt-3">Delete</button></form>
        </div></div></div>
    @empty<div class="col-12"><div class="alert alert-light border">No media uploaded yet.</div></div>@endforelse
    </div><div class="mt-4">{{ $assets->links() }}</div>
</div>
@endsection
