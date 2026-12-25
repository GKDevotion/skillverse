@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h2>Focus Zone Readiness Checklist</h2>
    <p class="text-muted">Prepare your environment before starting a focused session.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card mb-4"><div class="card-body">
        <h5>Add checklist item</h5>
        <form method="POST" action="{{ route('zone-checklist.store') }}">@csrf
            <div class="row g-2">
                <div class="col-md-4"><input class="form-control" name="label" maxlength="150" placeholder="e.g. Silence phone notifications" required></div>
                <div class="col-md-3"><select class="form-select" name="focus_zone_id"><option value="">All zones</option>@foreach($zones as $zone)<option value="{{ $zone->id }}">{{ $zone->name }}</option>@endforeach</select></div>
                <div class="col-md-2"><select class="form-select" name="check_group"><option value="workspace">Workspace</option><option value="digital">Digital</option><option value="comfort">Comfort</option><option value="planning">Planning</option><option value="other">Other</option></select></div>
                <div class="col-md-2"><label class="form-check mt-2"><input class="form-check-input" type="checkbox" name="is_essential" value="1"> Essential</label></div>
                <div class="col-md-1"><button class="btn btn-primary">Add</button></div>
            </div>
        </form>
    </div></div>
    <form method="POST" action="{{ route('zone-checklist.complete') }}">@csrf
        <div class="d-flex justify-content-between align-items-center mb-2"><h5>Today’s checklist</h5><button class="btn btn-success btn-sm">Save today’s checks</button></div>
        <div class="row g-2">
        @forelse($items as $item)
            <div class="col-md-6"><div class="border rounded p-3 d-flex justify-content-between align-items-center gap-2">
                <label class="form-check mb-0"><input class="form-check-input" type="checkbox" name="item_ids[]" value="{{ $item->id }}" {{ in_array($item->id, $doneIds) ? 'checked' : '' }}>
                    <span class="form-check-label">{{ $item->label }} @if($item->is_essential)<span class="badge bg-warning text-dark">Essential</span>@endif</span>
                    <small class="d-block text-muted">{{ ucfirst($item->check_group) }}</small>
                </label>
                <div class="text-nowrap">
                    <form method="POST" action="{{ route('zone-checklist.toggle', $item) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">Pause</button></form>
                    <form method="POST" action="{{ route('zone-checklist.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this item?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">×</button></form>
                </div>
            </div></div>
        @empty
            <div class="col-12"><div class="alert alert-light">Add your first readiness item above.</div></div>
        @endforelse
        </div>
    </form>
</div>
@endsection
