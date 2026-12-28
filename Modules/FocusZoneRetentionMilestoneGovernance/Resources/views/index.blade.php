@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div><h3 class="mb-1">Milestone Governance Overview</h3><p class="text-muted mb-0">Decision records and participant acknowledgements.</p></div>
        <a href="{{ route('focus-zone.retention.milestone-governance.export') }}" class="btn btn-outline-primary">Export CSV</a>
    </div>
    <div class="row g-3 mb-4">
        @foreach([['All decisions','decisions'],['Active decisions','active_decisions'],['Acknowledgements','acknowledgements'],['Accepted','accepted'],['Declined','declined']] as [$label,$key])
            <div class="col-6 col-lg"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">{{ $label }}</div><div class="display-6 fw-semibold">{{ number_format($summary[$key]) }}</div></div></div></div>
        @endforeach
    </div>
    <div class="card border-0 shadow-sm mb-4"><div class="card-header bg-white fw-semibold">Recent decisions</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Date</th><th>Milestone</th><th>Decision</th><th>Type</th><th>Status</th></tr></thead><tbody>
        @forelse($decisions as $d)<tr><td>{{ \Illuminate\Support\Carbon::parse($d->decided_on)->format('d M Y') }}</td><td>#{{ $d->milestone_id }}</td><td>{{ $d->decision_title }}</td><td>{{ ucfirst($d->decision_type) }}</td><td>{{ ucfirst($d->status) }}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-3">No decision records.</td></tr>@endforelse
    </tbody></table></div></div>
    <div class="card border-0 shadow-sm"><div class="card-header bg-white fw-semibold">Recent acknowledgements</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Date</th><th>Milestone</th><th>Participant</th><th>Type</th><th>Reference</th></tr></thead><tbody>
        @forelse($acknowledgements as $a)<tr><td>{{ \Illuminate\Support\Carbon::parse($a->acknowledged_on)->format('d M Y') }}</td><td>#{{ $a->milestone_id }}</td><td>{{ $a->participant_name }}</td><td>{{ ucfirst($a->acknowledgement_type) }}</td><td>{{ $a->reference_code ?: '—' }}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-3">No acknowledgement records.</td></tr>@endforelse
    </tbody></table></div></div>
</div>
@endsection
