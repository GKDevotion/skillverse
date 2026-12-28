@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Milestone Closure Handover</h1>
    <p class="text-muted">Record the transfer of completed milestone information and remaining follow-up work.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="card mb-4"><div class="card-header">Create handover</div><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.milestone.closure-handoffs.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label">Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div>
                <div class="col-md-5"><label class="form-label">Handover title</label><input class="form-control" name="handover_title" maxlength="180" required></div>
                <div class="col-md-3"><label class="form-label">Recipient</label><input class="form-control" name="recipient_name" maxlength="180" required></div>
                <div class="col-md-2"><label class="form-label">Recipient role</label><input class="form-control" name="recipient_role" maxlength="120"></div>
                <div class="col-md-3"><label class="form-label">Handover date</label><input class="form-control" type="date" name="handover_date"></div>
                <div class="col-12"><label class="form-label">Handover scope</label><textarea class="form-control" name="handover_scope" rows="2" required></textarea></div>
                <div class="col-12"><label class="form-label">Outstanding items</label><textarea class="form-control" name="outstanding_items" rows="2"></textarea></div>
                <div class="col-12"><button class="btn btn-primary">Save handover</button></div>
            </div>
        </form>
    </div></div>
    <div class="card"><div class="card-header">Your handovers</div><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Milestone</th><th>Handover</th><th>Recipient</th><th>Date</th><th>Status</th><th>Update</th></tr></thead><tbody>
        @forelse($records as $record)<tr><td>#{{ $record->milestone_id }}</td><td>{{ $record->handover_title }}<div class="small text-muted">{{ $record->handover_scope }}</div></td><td>{{ $record->recipient_name }}<div class="small text-muted">{{ $record->recipient_role }}</div></td><td>{{ optional($record->handover_date)->format('d M Y') ?: '—' }}</td><td>{{ ucfirst($record->status) }}</td>
        <td><form method="POST" action="{{ route('focus-zone.retention.milestone.closure-handoffs.update',$record) }}" class="d-grid gap-1">@csrf @method('PATCH')
            <select class="form-select form-select-sm" name="status">@foreach(['draft','sent','acknowledged','completed'] as $status)<option value="{{ $status }}" @selected($record->status===$status)>{{ ucfirst($status) }}</option>@endforeach</select>
            <input class="form-control form-control-sm" name="acknowledgement_note" value="{{ $record->acknowledgement_note }}" placeholder="Acknowledgement note">
            <button class="btn btn-sm btn-outline-primary">Save</button></form></td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">No handovers recorded.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $records->links() }}</div></div>
</div>
@endsection
