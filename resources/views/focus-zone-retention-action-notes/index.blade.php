@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-1">Retention Action Notes</h3>
    <p class="text-muted">Record progress updates, decisions, blockers and completion notes.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone-retention-action-notes.store') }}" class="row g-3">
            @csrf
            <div class="col-md-5"><label class="form-label">Action</label><select name="action_id" class="form-select" required>
                <option value="">Select action</option>@foreach($actions as $action)<option value="{{ $action->id }}">{{ $action->action_title }}</option>@endforeach
            </select></div>
            <div class="col-md-3"><label class="form-label">Note type</label><select name="note_type" class="form-select">
                <option value="update">Update</option><option value="decision">Decision</option><option value="blocker">Blocker</option><option value="completion">Completion</option>
            </select></div>
            <div class="col-md-4"><label class="form-label">Note</label><textarea name="note" class="form-control" rows="2" required maxlength="5000"></textarea></div>
            <div class="col-12"><button class="btn btn-primary">Save note</button></div>
        </form>
    </div></div>

    <div class="card"><div class="list-group list-group-flush">
        @forelse($notes as $note)
            <div class="list-group-item py-3">
                <div class="d-flex justify-content-between gap-3">
                    <div><div class="fw-semibold">Action #{{ $note->action_id }} · {{ ucfirst($note->note_type) }}</div>
                        <div class="small text-muted">{{ $note->created_at->format('d M Y, h:i A') }}</div>
                        <p class="mb-0 mt-2">{{ $note->note }}</p>
                    </div>
                    <form method="POST" action="{{ route('focus-zone-retention-action-notes.destroy', $note) }}">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Delete</button></form>
                </div>
            </div>
        @empty<div class="list-group-item text-center text-muted py-4">No notes recorded.</div>@endforelse
    </div><div class="card-body">{{ $notes->links() }}</div></div>
</div>
@endsection
