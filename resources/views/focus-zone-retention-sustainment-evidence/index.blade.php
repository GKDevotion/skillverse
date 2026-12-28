@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div><h1 class="h3 mb-1">Sustainment Evidence Register</h1><p class="text-muted mb-0">Keep references that demonstrate ongoing outcomes and improvements.</p></div>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.sustainment.evidence.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Title</label><input class="form-control" name="title" maxlength="180" required></div>
                <div class="col-md-3"><label class="form-label">Evidence type</label><select class="form-select" name="evidence_type"><option value="document">Document</option><option value="link">Link</option><option value="metric">Metric</option><option value="feedback">Feedback</option><option value="other">Other</option></select></div>
                <div class="col-md-5"><label class="form-label">Reference / URL</label><input class="form-control" name="reference" maxlength="500"></div>
                <div class="col-md-3"><label class="form-label">Recorded on</label><input class="form-control" type="date" name="recorded_on"></div>
                <div class="col-md-9"><label class="form-label">Description</label><input class="form-control" name="description" maxlength="5000"></div>
            </div>
            <button class="btn btn-primary mt-3">Add evidence</button>
        </form>
    </div></div>
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Title</th><th>Type</th><th>Recorded</th><th>Reference</th><th></th></tr></thead>
        <tbody>@forelse($rows as $row)
        <tr><td>{{ $row->title }}</td><td>{{ ucfirst($row->evidence_type) }}</td><td>{{ $row->recorded_on ?: '—' }}</td><td>@if($row->reference)<span class="text-break">{{ $row->reference }}</span>@else—@endif</td><td class="text-end"><form method="POST" action="{{ route('focus-zone.retention.sustainment.evidence.destroy', $row->id) }}" onsubmit="return confirm('Delete this evidence record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty<tr><td colspan="5" class="text-center text-muted py-4">No evidence records yet.</td></tr>@endforelse</tbody>
    </table></div><div class="card-body">{{ $rows->links() }}</div></div>
</div>
@endsection
