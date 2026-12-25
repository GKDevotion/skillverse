@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Match Triggers to Strategies</h1>
    <p class="text-muted mb-4">Choose a practical response for each distraction trigger you have recorded.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <form method="POST" action="{{ route('trigger-strategy-links.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-5"><label class="form-label">Distraction trigger</label><select class="form-select" name="distraction_trigger_id" required><option value="">Select trigger</option>@foreach($triggers as $trigger)<option value="{{ $trigger->id }}">{{ $trigger->trigger_name }}</option>@endforeach</select></div>
                <div class="col-md-5"><label class="form-label">Prevention strategy</label><select class="form-select" name="distraction_strategy_id" required><option value="">Select strategy</option>@foreach($strategies as $strategy)<option value="{{ $strategy->id }}">{{ $strategy->title }}</option>@endforeach</select></div>
                <div class="col-md-2"><label class="form-label">Personal note</label><input class="form-control" name="personal_note" maxlength="500" placeholder="Optional"></div>
            </div>
            <button class="btn btn-primary mt-3" @if($triggers->isEmpty() || $strategies->isEmpty()) disabled @endif>Save link</button>
            @if($triggers->isEmpty() || $strategies->isEmpty())<p class="small text-muted mt-2 mb-0">Add at least one active trigger and one active strategy first.</p>@endif
        </form>
    </div></div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5">Your trigger-to-strategy links</h2>
        @forelse($links as $link)
            <div class="d-flex justify-content-between align-items-start border-bottom py-3 gap-3">
                <div><strong>{{ $link->trigger_name }}</strong><div class="text-primary small">Try: {{ $link->strategy_title }}</div>@if($link->personal_note)<div class="small text-muted">{{ $link->personal_note }}</div>@endif<div class="small text-muted">{{ $link->is_active ? 'Active' : 'Paused' }}</div></div>
                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('trigger-strategy-links.toggle', $link->id) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">{{ $link->is_active ? 'Pause' : 'Activate' }}</button></form>
                    <form method="POST" action="{{ route('trigger-strategy-links.destroy', $link->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form>
                </div>
            </div>
        @empty<p class="text-muted mb-0">No links created yet.</p>@endforelse
    </div></div>
</div>
@endsection
