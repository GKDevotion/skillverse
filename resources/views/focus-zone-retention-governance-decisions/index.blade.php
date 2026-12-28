@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">Governance Decisions</h1>
    <p class="text-muted">Record the decision, its rationale and any planned review date.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('focus-zone-retention-governance-decisions.store') }}" class="card card-body mb-4">
        @csrf
        <div class="mb-3"><label class="form-label">Subject</label><input name="subject" class="form-control" required maxlength="180" value="{{ old('subject') }}"></div>
        <div class="mb-3"><label class="form-label">Context</label><textarea name="context" class="form-control" rows="2">{{ old('context') }}</textarea></div>
        <div class="mb-3"><label class="form-label">Decision</label><textarea name="decision" class="form-control" rows="2" required>{{ old('decision') }}</textarea></div>
        <div class="mb-3"><label class="form-label">Rationale</label><textarea name="rationale" class="form-control" rows="2">{{ old('rationale') }}</textarea></div>
        <div class="row"><div class="col-md-4 mb-3"><label class="form-label">Status</label><select name="decision_status" class="form-select">@foreach(['draft','approved','rejected','deferred'] as $v)<option value="{{ $v }}">{{ ucfirst($v) }}</option>@endforeach</select></div><div class="col-md-4 mb-3"><label class="form-label">Decided on</label><input type="date" name="decided_on" class="form-control"></div><div class="col-md-4 mb-3"><label class="form-label">Review on</label><input type="date" name="review_on" class="form-control"></div></div>
        <button class="btn btn-primary align-self-start">Save decision</button>
    </form>
    <div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Subject</th><th>Status</th><th>Decision date</th><th>Review date</th></tr></thead><tbody>
    @forelse($items as $item)<tr><td>{{ $item->subject }}</td><td>{{ ucfirst($item->decision_status) }}</td><td>{{ optional($item->decided_on)->format('d M Y') }}</td><td>{{ optional($item->review_on)->format('d M Y') }}</td></tr>
    @empty<tr><td colspan="4" class="text-center text-muted py-4">No decisions recorded.</td></tr>@endforelse
    </tbody></table></div></div><div class="mt-3">{{ $items->links() }}</div>
</div>
@endsection
