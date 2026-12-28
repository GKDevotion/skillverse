@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-1">Retention Action Escalations</h3>
    <p class="text-muted">Record issues that need additional attention and track their resolution.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone-retention-action-escalations.store') }}" class="row g-3">
            @csrf
            <div class="col-md-4"><label class="form-label">Action item</label><select name="action_id" class="form-select" required>
                <option value="">Select action</option>@foreach($actions as $action)<option value="{{ $action->id }}">{{ $action->action_title }} (#{{ $action->id }})</option>@endforeach
            </select></div>
            <div class="col-md-4"><label class="form-label">Reason</label><input name="reason" class="form-control" maxlength="180" required></div>
            <div class="col-md-4"><label class="form-label">Priority</label><select name="priority" class="form-select">
                <option value="low">Low</option><option value="normal" selected>Normal</option><option value="high">High</option><option value="critical">Critical</option>
            </select></div>
            <div class="col-12"><label class="form-label">Details</label><textarea name="details" class="form-control" rows="2"></textarea></div>
            <div class="col-12"><button class="btn btn-primary">Record escalation</button></div>
        </form>
    </div></div>

    <div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Reason</th><th>Action</th><th>Priority</th><th>Status</th><th style="min-width:300px">Update</th></tr></thead><tbody>
        @forelse($escalations as $item)
            <tr><td><strong>{{ $item->reason }}</strong><div class="small text-muted">{{ $item->details }}</div></td>
                <td>#{{ $item->action_id }}</td><td>{{ ucfirst($item->priority) }}</td><td>{{ ucfirst(str_replace('_',' ',$item->status)) }}</td>
                <td><form method="POST" action="{{ route('focus-zone-retention-action-escalations.update', $item) }}" class="d-flex gap-2">
                    @csrf @method('PUT')
                    <select name="priority" class="form-select form-select-sm">
                        @foreach(['low','normal','high','critical'] as $p)<option value="{{ $p }}" @selected($item->priority === $p)>{{ ucfirst($p) }}</option>@endforeach
                    </select>
                    <select name="status" class="form-select form-select-sm">
                        @foreach(['open','in_review','resolved','withdrawn'] as $st)<option value="{{ $st }}" @selected($item->status === $st)>{{ ucfirst(str_replace('_',' ',$st)) }}</option>@endforeach
                    </select>
                    <input type="hidden" name="details" value="{{ $item->details }}">
                    <button class="btn btn-sm btn-outline-primary">Save</button>
                </form></td></tr>
        @empty<tr><td colspan="5" class="text-center text-muted py-4">No escalations recorded.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $escalations->links() }}</div></div>
</div>
@endsection
