@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-1">Milestone Change Log</h3>
    <p class="text-muted">Record milestone changes and the reason behind each decision.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.milestone-changes.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label">Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div>
                <div class="col-md-3"><label class="form-label">Field changed</label><input class="form-control" name="field_name" maxlength="100" placeholder="e.g. due_on" required></div>
                <div class="col-md-3"><label class="form-label">Old value</label><input class="form-control" name="old_value"></div>
                <div class="col-md-4"><label class="form-label">New value</label><input class="form-control" name="new_value"></div>
                <div class="col-md-8"><label class="form-label">Reason / context</label><textarea class="form-control" name="change_reason" rows="2"></textarea></div>
                <div class="col-md-2"><label class="form-label">Changed on</label><input class="form-control" type="datetime-local" name="changed_at"></div>
                <div class="col-md-2 align-self-end"><button class="btn btn-primary w-100">Record change</button></div>
            </div>
        </form>
    </div></div>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
        <thead><tr><th>Date</th><th>Milestone</th><th>Field</th><th>Old value</th><th>New value</th><th>Reason</th><th></th></tr></thead>
        <tbody>@forelse($changes as $change)
            <tr><td>{{ $change->changed_at?->format('d M Y H:i') }}</td><td>#{{ $change->milestone_id }}</td><td>{{ $change->field_name }}</td><td>{{ $change->old_value }}</td><td>{{ $change->new_value }}</td><td>{{ $change->change_reason }}</td><td><form method="POST" action="{{ route('focus-zone.retention.milestone-changes.destroy', $change->id) }}" onsubmit="return confirm('Delete this log entry?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty<tr><td colspan="7" class="text-center text-muted py-4">No change records yet.</td></tr>@endforelse</tbody>
    </table></div><div class="card-body">{{ $changes->links() }}</div></div>
</div>
@endsection
