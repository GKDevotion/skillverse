@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-1">Retention Action Checklists</h3>
    <p class="text-muted">Break follow-up actions into small, trackable steps.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone-retention-action-checklists.store') }}" class="row g-3">
            @csrf
            <div class="col-md-5"><label class="form-label">Action</label><select name="action_id" class="form-select" required>
                <option value="">Select action</option>@foreach($actions as $action)<option value="{{ $action->id }}">{{ $action->action_title }}</option>@endforeach
            </select></div>
            <div class="col-md-5"><label class="form-label">Checklist step</label><input name="item_title" class="form-control" maxlength="180" required></div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Add step</button></div>
        </form>
    </div></div>

    <div class="card"><div class="list-group list-group-flush">
        @forelse($items as $item)
            <div class="list-group-item d-flex justify-content-between align-items-center gap-3">
                <div><div class="{{ $item->is_completed ? 'text-decoration-line-through text-muted' : '' }}">{{ $item->item_title }}</div>
                    <div class="small text-muted">Action #{{ $item->action_id }} · {{ $item->is_completed ? 'Completed' : 'Pending' }}</div></div>
                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('focus-zone-retention-action-checklists.toggle', $item) }}">@csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-primary">{{ $item->is_completed ? 'Reopen' : 'Complete' }}</button></form>
                    <form method="POST" action="{{ route('focus-zone-retention-action-checklists.destroy', $item) }}">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Delete</button></form>
                </div>
            </div>
        @empty<div class="list-group-item text-center text-muted py-4">No checklist steps created.</div>@endforelse
    </div><div class="card-body">{{ $items->links() }}</div></div>
</div>
@endsection
