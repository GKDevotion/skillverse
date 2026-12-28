@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3"><h3>Retention Compliance Report</h3><a class="btn btn-outline-primary" href="{{ route('focus-zone.retention-compliance.export', request()->query()) }}">Export CSV</a></div>
    <form method="GET" class="mb-3"><div class="row g-2"><div class="col-md-4"><select class="form-select" name="policy_id"><option value="">All policies</option>@foreach($policies as $p)<option value="{{ $p->id }}" @selected(request('policy_id')==$p->id)>{{ $p->name }}</option>@endforeach</select></div><div class="col-md-2"><button class="btn btn-primary">Filter</button></div></div></form>
    <div class="row g-3 mb-4">
    @foreach(['assigned'=>'Assigned archives','reviewed'=>'Archives reviewed','not_reviewed'=>'Not reviewed','pending_reminders'=>'Pending reminders','completed_reviews'=>'Reviews recorded'] as $k=>$label)
        <div class="col-6 col-lg"><div class="card h-100"><div class="card-body"><div class="small text-muted">{{ $label }}</div><div class="fs-3 fw-semibold">{{ $summary[$k] }}</div></div></div></div>
    @endforeach
    </div>
    <div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Archive</th><th>Policy</th><th>Reviews</th><th>Last reviewed</th><th>Last outcome</th><th>Pending reminders</th></tr></thead><tbody>
    @forelse($rows as $r)<tr><td>{{ $r->archive_id }}</td><td>{{ $r->policy_name }}</td><td>{{ $r->review_count }}</td><td>{{ $r->last_reviewed?->format('d M Y') ?? '—' }}</td><td>{{ $r->last_outcome ? str_replace('_',' ',$r->last_outcome) : '—' }}</td><td>{{ $r->pending_reminders }}</td></tr>
    @empty<tr><td colspan="6" class="text-center">No assigned archives found.</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection
