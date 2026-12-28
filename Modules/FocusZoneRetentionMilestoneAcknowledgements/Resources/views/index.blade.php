@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-1">Milestone Acknowledgements</h3>
    <p class="text-muted">Track participant feedback and acknowledgement records for your milestones.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.milestone-acknowledgements.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label">Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div>
                <div class="col-md-3"><label class="form-label">Participant name</label><input class="form-control" name="participant_name" maxlength="160" required></div>
                <div class="col-md-2"><label class="form-label">Role</label><input class="form-control" name="participant_role" maxlength="100"></div>
                <div class="col-md-2"><label class="form-label">Type</label><select class="form-select" name="acknowledgement_type"><option value="reviewed">Reviewed</option><option value="accepted">Accepted</option><option value="commented">Commented</option><option value="declined">Declined</option></select></div>
                <div class="col-md-3"><label class="form-label">Acknowledged on</label><input class="form-control" type="date" name="acknowledged_on" required></div>
                <div class="col-md-4"><label class="form-label">Reference code (optional)</label><input class="form-control" name="reference_code" maxlength="80"></div>
                <div class="col-md-8"><label class="form-label">Comment</label><textarea class="form-control" name="comment" rows="2"></textarea></div>
                <div class="col-12"><button class="btn btn-primary">Save acknowledgement</button></div>
            </div>
        </form>
    </div></div>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Date</th><th>Milestone</th><th>Participant</th><th>Role</th><th>Type</th><th>Comment</th><th></th></tr></thead>
        <tbody>@forelse($acknowledgements as $a)
            <tr><td>{{ $a->acknowledged_on?->format('d M Y') }}</td><td>#{{ $a->milestone_id }}</td><td>{{ $a->participant_name }}</td><td>{{ $a->participant_role ?: '—' }}</td><td>{{ ucfirst($a->acknowledgement_type) }}</td><td>{{ $a->comment }}</td><td><form method="POST" action="{{ route('focus-zone.retention.milestone-acknowledgements.destroy', $a->id) }}" onsubmit="return confirm('Delete this acknowledgement record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty<tr><td colspan="7" class="text-center text-muted py-4">No acknowledgement records.</td></tr>@endforelse</tbody>
    </table></div><div class="card-body">{{ $acknowledgements->links() }}</div></div>
</div>
@endsection
