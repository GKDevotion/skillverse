@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Milestone Reopen Requests</h1>
    <p class="text-muted">Track requests to reopen a previously closed retention milestone.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="card mb-4"><div class="card-header">New reopen request</div><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.milestone.reopen-requests.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label">Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div>
                <div class="col-md-6"><label class="form-label">Request title</label><input class="form-control" name="title" maxlength="180" required></div>
                <div class="col-md-4"><label class="form-label">Priority</label><select class="form-select" name="priority"><option value="normal">Normal</option><option value="low">Low</option><option value="high">High</option><option value="urgent">Urgent</option></select></div>
                <div class="col-12"><label class="form-label">Reason for reopening</label><textarea class="form-control" name="reopen_reason" rows="2" required></textarea></div>
                <div class="col-12"><label class="form-label">Required follow-up</label><textarea class="form-control" name="required_follow_up" rows="2"></textarea></div>
                <div class="col-12"><button class="btn btn-primary">Submit request</button></div>
            </div>
        </form>
    </div></div>
    <div class="card"><div class="card-header">Your requests</div><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Milestone</th><th>Request</th><th>Priority</th><th>Status</th><th>Decision note</th><th>Update</th></tr></thead><tbody>
        @forelse($records as $record)<tr><td>#{{ $record->milestone_id }}</td><td>{{ $record->title }}<div class="small text-muted">{{ $record->reopen_reason }}</div></td><td>{{ ucfirst($record->priority) }}</td><td>{{ ucwords(str_replace('_',' ',$record->status)) }}</td><td>{{ $record->decision_note ?: '—' }}</td>
        <td><form method="POST" action="{{ route('focus-zone.retention.milestone.reopen-requests.update',$record) }}" class="d-grid gap-1">@csrf @method('PATCH')
            <select class="form-select form-select-sm" name="status">@foreach(['requested','under_review','approved','rejected','completed'] as $status)<option value="{{ $status }}" @selected($record->status===$status)>{{ ucwords(str_replace('_',' ',$status)) }}</option>@endforeach</select>
            <input class="form-control form-control-sm" name="decision_note" value="{{ $record->decision_note }}" placeholder="Decision note">
            <button class="btn btn-sm btn-outline-primary">Save</button></form></td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">No reopen requests yet.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $records->links() }}</div></div>
</div>
@endsection
