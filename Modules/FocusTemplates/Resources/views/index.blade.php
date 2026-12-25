@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h3">My Focus Templates</h1><p class="text-muted">Save reusable focus-session durations.</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="card mb-4"><div class="card-body"><form method="POST" action="{{ route('focus-templates.store') }}" class="row g-2">@csrf
<div class="col-md-4"><input class="form-control" name="name" maxlength="80" placeholder="Template name" required></div><div class="col-md-4"><input class="form-control" name="purpose" maxlength="160" placeholder="Purpose (optional)"></div><div class="col-md-2"><input class="form-control" type="number" name="duration_minutes" min="5" max="180" value="25" required></div><div class="col-md-2"><button class="btn btn-primary w-100">Save</button></div></form></div></div>
@forelse($templates as $t)<div class="card mb-2"><div class="card-body d-flex justify-content-between"><div><strong>{{ $t->name }}</strong><div class="small text-muted">{{ $t->purpose }}</div>{{ $t->duration_minutes }} minutes</div><form method="POST" action="{{ route('focus-templates.destroy',$t->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></div></div>@empty<p class="text-muted">No templates yet.</p>@endforelse
{{ $templates->links() }}</div>
@endsection