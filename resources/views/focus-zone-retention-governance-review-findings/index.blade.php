@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3">Governance Review Findings</h1>
    <p class="text-muted">Capture observations and recommended corrective actions.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('focus-zone-retention-governance-findings.store') }}" class="card card-body mb-4">
        @csrf
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Finding title</label><input name="finding_title" class="form-control" required maxlength="180"></div>
            <div class="col-md-4"><label class="form-label">Reference</label><input name="finding_reference" class="form-control" maxlength="40"></div>
            <div class="col-md-6"><label class="form-label">Observation</label><textarea name="observation" class="form-control" rows="3"></textarea></div>
            <div class="col-md-6"><label class="form-label">Expected condition</label><textarea name="expected_condition" class="form-control" rows="3"></textarea></div>
            <div class="col-md-4"><label class="form-label">Severity</label><select name="finding_severity" class="form-select">@foreach(['low','medium','high','critical'] as $v)<option value="{{ $v }}">{{ ucfirst($v) }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label">Status</label><select name="finding_status" class="form-select">@foreach(['open','action_planned','in_progress','closed','accepted'] as $v)<option value="{{ $v }}">{{ str_replace('_',' ',ucfirst($v)) }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label">Target date</label><input type="date" name="target_date" class="form-control"></div>
            <div class="col-12"><label class="form-label">Recommended action</label><textarea name="recommended_action" class="form-control" rows="2"></textarea></div>
            <div class="col-md-4"><label class="form-label">Closed on</label><input type="date" name="closed_on" class="form-control"></div>
        </div><button class="btn btn-primary mt-3 align-self-start">Save finding</button>
    </form>
    <div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Finding</th><th>Severity</th><th>Status</th><th>Target</th></tr></thead><tbody>
    @forelse($items as $item)<tr><td>{{ $item->finding_title }}<div class="small text-muted">{{ $item->finding_reference }}</div></td><td>{{ ucfirst($item->finding_severity) }}</td><td>{{ str_replace('_',' ',ucfirst($item->finding_status)) }}</td><td>{{ optional($item->target_date)->format('d M Y') }}</td></tr>
    @empty<tr><td colspan="4" class="text-center text-muted py-4">No findings recorded.</td></tr>@endforelse
    </tbody></table></div></div><div class="mt-3">{{ $items->links() }}</div>
</div>
@endsection
