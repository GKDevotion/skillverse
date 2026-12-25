@extends('layouts.app')
@section('content')
<div class="container py-4">
 <h2 class="h4">Distraction Categories</h2>
 <p class="text-muted">Create labels to understand what interrupts your focus.</p>
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 <form method="POST" action="{{ route('distraction-categories.store') }}" class="card card-body mb-3">
  @csrf <div class="row g-2 align-items-end">
   <div class="col-md-7"><label class="form-label">Category name</label><input class="form-control" name="name" maxlength="80" required placeholder="e.g. Notifications"></div>
   <div class="col-md-3"><label class="form-label">Color</label><input class="form-control form-control-color" type="color" name="color" value="#6c757d"></div>
   <div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div>
  </div>
 </form>
 <div class="list-group">
 @forelse($categories as $category)
  <div class="list-group-item d-flex justify-content-between align-items-center">
   <span><span class="d-inline-block rounded-circle me-2" style="width:12px;height:12px;background:{{ $category->color }}"></span>{{ $category->name }}</span>
   <form method="POST" action="{{ route('distraction-categories.destroy',$category) }}" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
  </div>
 @empty <div class="list-group-item text-muted">No categories created yet.</div> @endforelse
 </div>
</div>
@endsection
