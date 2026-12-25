@extends('layouts.app')
@section('content')
<div class="container py-4">
 <div class="d-flex justify-content-between align-items-center mb-3"><h2>My Focus Zones</h2><span class="text-muted">Organise spaces for focused work</span></div>
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 <div class="card mb-4"><div class="card-body"><h5>Create a focus zone</h5>
 <form method="POST" action="{{ route('focus-zones.store') }}">@csrf
 <div class="row g-2"><div class="col-md-4"><input class="form-control" name="name" maxlength="100" placeholder="e.g. Study desk" required></div>
 <div class="col-md-3"><select class="form-select" name="zone_type"><option value="workspace">Workspace</option><option value="digital">Digital</option><option value="study">Study</option><option value="reading">Reading</option><option value="other">Other</option></select></div>
 <div class="col-md-3"><input class="form-control" name="description" placeholder="Short description"></div><div class="col-md-2"><button class="btn btn-primary w-100">Add zone</button></div></div>
 </form></div></div>
 <div class="row g-3">@forelse($zones as $zone)<div class="col-md-6"><div class="card h-100"><div class="card-body d-flex justify-content-between gap-3"><div><h5>{{ $zone->name }}</h5><span class="badge bg-secondary">{{ ucfirst($zone->zone_type) }}</span><p class="text-muted mb-0 mt-2">{{ $zone->description }}</p></div><div class="text-end"><span class="badge {{ $zone->is_active ? 'bg-success':'bg-secondary' }}">{{ $zone->is_active?'Active':'Paused' }}</span>
 <form class="mt-2" method="POST" action="{{ route('focus-zones.toggle',$zone) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-primary">Toggle</button></form>
 <form class="mt-1" method="POST" action="{{ route('focus-zones.destroy',$zone) }}" onsubmit="return confirm('Delete this zone?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></div></div></div></div>
 @empty<div class="col-12"><div class="alert alert-light">No focus zones yet. Add a workspace or study area to get started.</div></div>@endforelse</div>
</div>
@endsection
