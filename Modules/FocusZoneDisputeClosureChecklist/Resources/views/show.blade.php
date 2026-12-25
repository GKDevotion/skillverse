@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div><h1 class="h3 mb-1">Dispute Closure Checklist</h1><div class="text-muted">Case #{{ $case->id }}</div></div>
        <span class="badge bg-primary">{{ $completed }} / {{ $total }} completed</span>
    </div>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <div class="progress mb-4" role="progressbar" aria-valuenow="{{ $total ? round($completed / $total * 100) : 0 }}" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar" style="width: {{ $total ? round($completed / $total * 100) : 0 }}%"></div>
    </div>
    @foreach($items as $item)
        <form method="POST" action="{{ route('focus-zone.dispute-closure-checklist.update', [$case->id, $item->id]) }}" class="card mb-3">
            @csrf @method('PUT')
            <div class="card-body">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="is_completed" value="1" id="item{{ $item->id }}" {{ $item->is_completed ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="item{{ $item->id }}">{{ $item->item_label }}</label>
                </div>
                <input type="hidden" name="is_completed" value="0">
                <textarea class="form-control mb-2" name="note" rows="2" placeholder="Optional note">{{ $item->note }}</textarea>
                <button class="btn btn-sm btn-outline-primary">Save item</button>
            </div>
        </form>
    @endforeach
</div>
@endsection
