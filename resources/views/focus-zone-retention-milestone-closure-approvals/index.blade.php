@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Milestone Closure Approval Requests</h1>
            <p class="text-muted mb-0">Track requests for review before marking a retention milestone complete.</p>
        </div>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif

    <div class="card mb-4">
        <div class="card-header">Create closure request</div>
        <div class="card-body">
            <form method="POST" action="{{ route('focus-zone.retention.milestone.closure-approvals.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3"><label class="form-label">Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" value="{{ old('milestone_id') }}" required></div>
                    <div class="col-md-5"><label class="form-label">Request title</label><input class="form-control" name="request_title" maxlength="180" value="{{ old('request_title') }}" required></div>
                    <div class="col-md-4"><label class="form-label">Requested reviewer</label><input class="form-control" name="requested_reviewer" maxlength="180" value="{{ old('requested_reviewer') }}"></div>
                    <div class="col-12"><label class="form-label">Closure summary</label><textarea class="form-control" name="closure_summary" rows="3">{{ old('closure_summary') }}</textarea></div>
                    <div class="col-12"><button class="btn btn-primary">Submit request</button></div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Your requests</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Milestone</th><th>Request</th><th>Reviewer</th><th>Status</th><th>Review note</th><th>Update</th></tr></thead>
                <tbody>
                @forelse($records as $record)
                    <tr>
                        <td>#{{ $record->milestone_id }}</td><td>{{ $record->request_title }}<div class="small text-muted">{{ optional($record->requested_at)->format('d M Y') }}</div></td>
                        <td>{{ $record->requested_reviewer ?: '—' }}</td><td><span class="badge bg-secondary">{{ str_replace('_', ' ', ucfirst($record->status)) }}</span></td><td>{{ $record->review_note ?: '—' }}</td>
                        <td>
                            <form method="POST" action="{{ route('focus-zone.retention.milestone.closure-approvals.update', $record) }}" class="d-flex gap-2">
                                @csrf @method('PATCH')
                                <select class="form-select form-select-sm" name="status">
                                    @foreach(['pending','approved','rejected','needs_changes'] as $status)<option value="{{ $status }}" @selected($record->status === $status)>{{ ucwords(str_replace('_',' ',$status)) }}</option>@endforeach
                                </select>
                                <input class="form-control form-control-sm" name="review_note" placeholder="Note" value="{{ $record->review_note }}">
                                <button class="btn btn-sm btn-outline-primary">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty <tr><td colspan="6" class="text-center text-muted py-4">No closure requests yet.</td></tr> @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $records->links() }}</div>
    </div>
</div>
@endsection
