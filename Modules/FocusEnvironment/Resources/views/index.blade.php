@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div><h1 class="h3 mb-1">Focus Environment Checklist</h1><p class="text-muted mb-0">Prepare your workspace before starting a focus session.</p></div>
        <a class="btn btn-outline-secondary btn-sm" href="{{ route('focus-environment.history') }}">Check history</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <h2 class="h5">Add checklist item</h2>
        <form method="POST" action="{{ route('focus-environment.items.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-5"><label class="form-label">Item</label><input class="form-control" name="item_name" maxlength="140" required placeholder="Silence phone notifications"></div>
                <div class="col-md-3"><label class="form-label">Category</label><select class="form-select" name="category">@foreach(['workspace','digital','comfort','planning','other'] as $category)<option value="{{ $category }}">{{ ucfirst($category) }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">Details (optional)</label><input class="form-control" name="details" maxlength="500"></div>
                <div class="col-12"><label class="form-check-label"><input class="form-check-input me-2" type="checkbox" name="is_required" value="1"> Mark as an essential item</label></div>
            </div>
            <button class="btn btn-primary mt-3">Add item</button>
        </form>
    </div></div>

    <form method="POST" action="{{ route('focus-environment.check') }}">
        @csrf
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h2 class="h5">Today's preparation</h2>
            @forelse($items->where('is_active', true) as $item)
                <label class="d-flex align-items-start gap-2 border-bottom py-3">
                    <input class="form-check-input mt-1" type="checkbox" name="checked_ids[]" value="{{ $item->id }}">
                    <span class="flex-grow-1"><strong>{{ $item->item_name }}</strong> @if($item->is_required)<span class="badge bg-light text-dark">Essential</span>@endif
                        <span class="d-block small text-muted">{{ ucfirst($item->category) }} @if($item->details) · {{ $item->details }}@endif</span>
                    </span>
                    <span class="ms-auto">
                        <button class="btn btn-sm btn-outline-secondary" type="button" onclick="event.preventDefault();document.getElementById('toggle-item-{{ $item->id }}').submit();">Pause</button>
                    </span>
                </label>
            @empty
                <p class="text-muted">Add checklist items to prepare your focus environment.</p>
            @endforelse
            <div class="mt-3"><label class="form-label">Preparation note (optional)</label><textarea class="form-control" name="note" rows="2" maxlength="2000">{{ $todayCheck->note ?? '' }}</textarea></div>
            <button class="btn btn-primary mt-3">Save today's check</button>
            @if($todayCheck)<p class="small text-muted mt-2 mb-0">Previously saved today: {{ $todayCheck->items_checked }} of {{ $todayCheck->items_total }} items checked. Saving again updates today's record.</p>@endif
        </div></div>
    </form>

    @foreach($items as $item)
        <form id="toggle-item-{{ $item->id }}" method="POST" action="{{ route('focus-environment.items.toggle', $item) }}" class="d-none">@csrf @method('PATCH')</form>
    @endforeach
</div>
@endsection
