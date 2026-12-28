@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Milestone Closure Archive Register</h1>
    <p class="text-muted">Maintain references and retention review status for archived closure records.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="card mb-4"><div class="card-header">Register archive item</div><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.milestone.closure-archive.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label">Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div>
                <div class="col-md-3"><label class="form-label">Archive reference</label><input class="form-control" name="archive_reference" maxlength="100" required></div>
                <div class="col-md-4"><label class="form-label">Archive title</label><input class="form-control" name="archive_title" maxlength="180" required></div>
                <div class="col-md-3"><label class="form-label">Record category</label><select class="form-select" name="record_category">@foreach(['closure_summary','evidence','approval','correspondence','other'] as $type)<option value="{{ $type }}">{{ ucwords(str_replace('_',' ',$type)) }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label">Archive location / link</label><input class="form-control" name="archive_location" maxlength="500"></div>
                <div class="col-md-3"><label class="form-label">Archived on</label><input class="form-control" type="date" name="archived_on"></div>
                <div class="col-md-3"><label class="form-label">Review due</label><input class="form-control" type="date" name="review_due_on"></div>
                <div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="2"></textarea></div>
                <div class="col-12"><button class="btn btn-primary">Add archive record</button></div>
            </div>
        </form>
    </div></div>
    <div class="card"><div class="card-header">Your archive records</div><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Reference</th><th>Milestone</th><th>Record</th><th>Archived</th><th>Retention</th><th>Update</th></tr></thead><tbody>
        @forelse($records as $record)<tr><td>{{ $record->archive_reference }}</td><td>#{{ $record->milestone_id }}</td><td>{{ $record->archive_title }}<div class="small text-muted">{{ ucwords(str_replace('_',' ',$record->record_category)) }}</div>@if($record->archive_location)<a href="{{ $record->archive_location }}" target="_blank" rel="noopener noreferrer" class="small">Open location</a>@endif</td><td>{{ optional($record->archived_on)->format('d M Y') ?: '—' }}</td><td>{{ ucwords(str_replace('_',' ',$record->retention_status)) }}</td>
        <td><form method="POST" action="{{ route('focus-zone.retention.milestone.closure-archive.update',$record) }}" class="d-grid gap-1">@csrf @method('PATCH')
            <select class="form-select form-select-sm" name="retention_status">@foreach(['active','review_due','eligible_for_disposal','on_hold','disposed'] as $status)<option value="{{ $status }}" @selected($record->retention_status===$status)>{{ ucwords(str_replace('_',' ',$status)) }}</option>@endforeach</select>
            <input class="form-control form-control-sm" type="date" name="review_due_on" value="{{ optional($record->review_due_on)->format('Y-m-d') }}">
            <input class="form-control form-control-sm" name="notes" value="{{ $record->notes }}" placeholder="Notes">
            <button class="btn btn-sm btn-outline-primary">Save</button></form></td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">No archive records yet.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $records->links() }}</div></div>
</div>
@endsection
