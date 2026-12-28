@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Milestone Closure Exceptions</h1>
    <p class="text-muted">Record justified exceptions that prevent normal milestone closure.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="card mb-4"><div class="card-header">Add exception</div><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.milestone.closure-exceptions.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label">Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div>
                <div class="col-md-3"><label class="form-label">Exception type</label><select class="form-select" name="exception_type" required><option value="">Choose</option>@foreach(['dependency','evidence_gap','approval_delay','scope_change','other'] as $type)<option value="{{ $type }}">{{ ucwords(str_replace('_',' ',$type)) }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">Title</label><input class="form-control" name="title" maxlength="180" required></div>
                <div class="col-md-3"><label class="form-label">Review due date</label><input class="form-control" type="date" name="review_due_date"></div>
                <div class="col-12"><label class="form-label">Reason</label><textarea class="form-control" name="reason" rows="2" required></textarea></div>
                <div class="col-12"><label class="form-label">Mitigation plan</label><textarea class="form-control" name="mitigation_plan" rows="2"></textarea></div>
                <div class="col-12"><button class="btn btn-primary">Record exception</button></div>
            </div>
        </form>
    </div></div>
    <div class="card"><div class="card-header">Your exceptions</div><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Milestone</th><th>Exception</th><th>Reason</th><th>Status</th><th>Mitigation / review date</th><th>Update</th></tr></thead><tbody>
        @forelse($records as $record)<tr><td>#{{ $record->milestone_id }}</td><td>{{ $record->title }}<div class="small text-muted">{{ ucwords(str_replace('_',' ',$record->exception_type)) }}</div></td><td>{{ $record->reason }}</td><td>{{ ucwords(str_replace('_',' ',$record->status)) }}</td><td>{{ $record->mitigation_plan ?: '—' }}<div class="small text-muted">{{ optional($record->review_due_date)->format('d M Y') }}</div></td>
        <td><form method="POST" action="{{ route('focus-zone.retention.milestone.closure-exceptions.update',$record) }}" class="d-grid gap-1">@csrf @method('PATCH')
            <select class="form-select form-select-sm" name="status">@foreach(['open','under_review','resolved','accepted'] as $status)<option value="{{ $status }}" @selected($record->status===$status)>{{ ucwords(str_replace('_',' ',$status)) }}</option>@endforeach</select>
            <input class="form-control form-control-sm" name="mitigation_plan" value="{{ $record->mitigation_plan }}" placeholder="Mitigation plan">
            <input class="form-control form-control-sm" type="date" name="review_due_date" value="{{ optional($record->review_due_date)->format('Y-m-d') }}">
            <button class="btn btn-sm btn-outline-primary">Save</button></form></td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">No closure exceptions recorded.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $records->links() }}</div></div>
</div>
@endsection
