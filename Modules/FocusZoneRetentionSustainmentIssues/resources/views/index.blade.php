@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">Retention Sustainment Issues</h1>
    <p class="text-muted">Capture risks or problems that could weaken outcomes after milestone closure.</p>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <div class="card shadow-sm mb-4"><div class="card-body">
        <h2 class="h5">Record issue</h2>
        <form method="POST" action="{{ route('focus-zone-retention-sustainment-issues.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Issue title</label><input class="form-control" name="issue_title" maxlength="180" required></div>
                <div class="col-md-3"><label class="form-label">Milestone ID (optional)</label><input class="form-control" type="number" min="1" name="milestone_id"></div>
                <div class="col-md-3"><label class="form-label">Identified on</label><input class="form-control" type="date" name="identified_on"></div>
                <div class="col-md-3"><label class="form-label">Severity</label><select class="form-select" name="severity">@foreach(['low','medium','high','critical'] as $v)<option value="{{ $v }}">{{ ucfirst($v) }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="issue_status">@foreach(['open','mitigating','resolved','accepted'] as $v)<option value="{{ $v }}">{{ ucfirst($v) }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">Target resolution</label><input class="form-control" type="date" name="target_resolution_date"></div>
                <div class="col-12"><label class="form-label">Impact description</label><textarea class="form-control" name="impact_description" rows="2"></textarea></div>
                <div class="col-12"><label class="form-label">Mitigation plan</label><textarea class="form-control" name="mitigation_plan" rows="2"></textarea></div>
                <div class="col-12"><label class="form-label">Resolution note</label><textarea class="form-control" name="resolution_note" rows="2"></textarea></div>
                <div class="col-12"><button class="btn btn-primary">Save issue</button></div>
            </div>
        </form>
    </div></div>
    <div class="card shadow-sm"><div class="card-body"><div class="table-responsive">
        <table class="table table-striped align-middle"><thead><tr><th>Issue</th><th>Severity</th><th>Status</th><th>Identified</th><th>Target</th><th>Impact</th><th>Delete</th></tr></thead><tbody>
        @forelse($items as $item)
        <tr><td>{{ $item->issue_title }}</td><td>{{ ucfirst($item->severity) }}</td><td>{{ ucfirst($item->issue_status) }}</td><td>{{ optional($item->identified_on)->format('d M Y') ?: '—' }}</td><td>{{ optional($item->target_resolution_date)->format('d M Y') ?: '—' }}</td><td>{{ \Illuminate\Support\Str::limit($item->impact_description, 75) }}</td>
        <td><form method="POST" action="{{ route('focus-zone-retention-sustainment-issues.destroy', $item) }}" onsubmit="return confirm('Delete this issue?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty <tr><td colspan="7" class="text-muted">No issues recorded.</td></tr> @endforelse
        </tbody></table></div>{{ $items->links() }}</div></div>
</div>
@endsection
