@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3">Governance Review Schedule</h1>
    <p class="text-muted">Plan periodic reviews of governance areas and controls.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('focus-zone-retention-governance-reviews.store') }}" class="card card-body mb-4">
        @csrf
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Review title</label><input name="review_title" class="form-control" required maxlength="180"></div>
            <div class="col-md-4"><label class="form-label">Reference</label><input name="review_reference" class="form-control" maxlength="40"></div>
            <div class="col-md-4"><label class="form-label">Scope</label><select name="review_scope" class="form-select">@foreach(['general','risks','controls','process','compliance'] as $v)<option value="{{ $v }}">{{ ucfirst($v) }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label">Start</label><input type="date" name="planned_start" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">End</label><input type="date" name="planned_end" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Status</label><select name="review_status" class="form-select">@foreach(['planned','in_progress','completed','cancelled'] as $v)<option value="{{ $v }}">{{ str_replace('_',' ',ucfirst($v)) }}</option>@endforeach</select></div>
            <div class="col-12"><label class="form-label">Objectives</label><textarea name="objectives" class="form-control" rows="2"></textarea></div>
            <div class="col-12"><label class="form-label">Notes</label><textarea name="review_notes" class="form-control" rows="2"></textarea></div>
        </div><button class="btn btn-primary mt-3 align-self-start">Schedule review</button>
    </form>
    <div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Review</th><th>Scope</th><th>Period</th><th>Status</th></tr></thead><tbody>
    @forelse($items as $item)<tr><td>{{ $item->review_title }}<div class="small text-muted">{{ $item->review_reference }}</div></td><td>{{ ucfirst($item->review_scope) }}</td><td>{{ optional($item->planned_start)->format('d M Y') }} – {{ optional($item->planned_end)->format('d M Y') }}</td><td>{{ str_replace('_',' ',ucfirst($item->review_status)) }}</td></tr>
    @empty<tr><td colspan="4" class="text-center text-muted py-4">No reviews scheduled.</td></tr>@endforelse
    </tbody></table></div></div><div class="mt-3">{{ $items->links() }}</div>
</div>
@endsection
