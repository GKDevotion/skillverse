@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div><h3 class="mb-1">Milestone Risk Register</h3><p class="text-muted mb-0">Identify, assess and track risks affecting your retention milestones.</p></div>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <h5 class="mb-3">Add a risk</h5>
        <form method="POST" action="{{ route('focus-zone.retention.milestone-risks.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div>
                <div class="col-md-5"><label class="form-label">Risk title</label><input class="form-control" name="risk_title" maxlength="180" required></div>
                <div class="col-md-2"><label class="form-label">Severity</label><select class="form-select" name="severity"><option>low</option><option selected>medium</option><option>high</option><option>critical</option></select></div>
                <div class="col-md-2"><label class="form-label">Likelihood</label><select class="form-select" name="likelihood"><option>low</option><option selected>medium</option><option>high</option></select></div>
                <div class="col-md-6"><label class="form-label">Details</label><textarea class="form-control" name="risk_details" rows="2"></textarea></div>
                <div class="col-md-6"><label class="form-label">Mitigation plan</label><textarea class="form-control" name="mitigation_plan" rows="2"></textarea></div>
                <div class="col-md-3"><label class="form-label">Review date</label><input class="form-control" type="date" name="target_review_on"></div>
                <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="open">Open</option><option value="mitigating">Mitigating</option><option value="monitoring">Monitoring</option><option value="resolved">Resolved</option></select></div>
                <div class="col-md-3 align-self-end"><button class="btn btn-primary w-100">Save risk</button></div>
            </div>
        </form>
    </div></div>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Risk</th><th>Milestone</th><th>Severity</th><th>Likelihood</th><th>Status</th><th>Review</th><th>Update</th></tr></thead>
        <tbody>
        @forelse($risks as $risk)
            <tr><td><strong>{{ $risk->risk_title }}</strong><div class="small text-muted">{{ $risk->risk_details }}</div></td><td>#{{ $risk->milestone_id }}</td><td>{{ ucfirst($risk->severity) }}</td><td>{{ ucfirst($risk->likelihood) }}</td><td>{{ ucfirst($risk->status) }}</td><td>{{ optional($risk->target_review_on)->format('d M Y') ?? '—' }}</td>
            <td><form method="POST" action="{{ route('focus-zone.retention.milestone-risks.update', $risk->id) }}" class="d-flex gap-1">@csrf @method('PUT')<input type="hidden" name="risk_title" value="{{ $risk->risk_title }}"><input type="hidden" name="risk_details" value="{{ $risk->risk_details }}"><input type="hidden" name="severity" value="{{ $risk->severity }}"><input type="hidden" name="likelihood" value="{{ $risk->likelihood }}"><input type="hidden" name="mitigation_plan" value="{{ $risk->mitigation_plan }}"><input type="hidden" name="target_review_on" value="{{ optional($risk->target_review_on)->format('Y-m-d') }}"><select class="form-select form-select-sm" name="status"><option value="open" @selected($risk->status==='open')>Open</option><option value="mitigating" @selected($risk->status==='mitigating')>Mitigating</option><option value="monitoring" @selected($risk->status==='monitoring')>Monitoring</option><option value="resolved" @selected($risk->status==='resolved')>Resolved</option></select><button class="btn btn-sm btn-outline-primary">Save</button></form></td></tr>
        @empty<tr><td colspan="7" class="text-center text-muted py-4">No risks recorded yet.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $risks->links() }}</div></div>
</div>
@endsection
