@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-1">Milestone Decision Register</h3>
    <p class="text-muted">Keep a record of decisions that shape milestone scope, timing and priorities.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.milestone-decisions.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label">Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div>
                <div class="col-md-4"><label class="form-label">Decision title</label><input class="form-control" name="decision_title" maxlength="180" required></div>
                <div class="col-md-2"><label class="form-label">Type</label><select class="form-select" name="decision_type"><option value="scope">Scope</option><option value="schedule">Schedule</option><option value="priority">Priority</option><option value="resource">Resource</option><option value="other">Other</option></select></div>
                <div class="col-md-2"><label class="form-label">Decided on</label><input class="form-control" type="date" name="decided_on" required></div>
                <div class="col-md-2"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active">Active</option><option value="superseded">Superseded</option><option value="withdrawn">Withdrawn</option></select></div>
                <div class="col-md-6"><label class="form-label">Decision details</label><textarea class="form-control" name="decision_details" rows="2"></textarea></div>
                <div class="col-md-6"><label class="form-label">Rationale</label><textarea class="form-control" name="rationale" rows="2"></textarea></div>
                <div class="col-12"><button class="btn btn-primary">Record decision</button></div>
            </div>
        </form>
    </div></div>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
        <thead><tr><th>Date</th><th>Milestone</th><th>Decision</th><th>Type</th><th>Details</th><th>Status</th></tr></thead>
        <tbody>@forelse($decisions as $d)
            <tr><td>{{ $d->decided_on?->format('d M Y') }}</td><td>#{{ $d->milestone_id }}</td><td class="fw-semibold">{{ $d->decision_title }}</td><td>{{ ucfirst($d->decision_type) }}</td><td>{{ $d->decision_details }}</td><td>{{ ucfirst($d->status) }}</td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">No decisions recorded.</td></tr>@endforelse</tbody>
    </table></div><div class="card-body">{{ $decisions->links() }}</div></div>
</div>
@endsection
