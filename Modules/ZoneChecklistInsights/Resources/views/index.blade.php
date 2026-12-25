@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h2>Zone Checklist Insights</h2>
    <p class="text-muted">Your completed readiness checklist items from {{ \Carbon\Carbon::parse($from)->format('d M') }} to {{ \Carbon\Carbon::parse($to)->format('d M Y') }}.</p>
    <div class="row g-3 mb-4">
        <div class="col-md-6"><div class="card card-body"><small class="text-muted">Items completed</small><h3>{{ $summary->completed_items ?? 0 }}</h3></div></div>
        <div class="col-md-6"><div class="card card-body"><small class="text-muted">Days with checklist activity</small><h3>{{ $summary->active_days ?? 0 }}</h3></div></div>
    </div>
    <h5>By checklist group</h5><div class="table-responsive"><table class="table"><thead><tr><th>Group</th><th>Completed items</th></tr></thead><tbody>
    @forelse($byGroup as $row)<tr><td>{{ ucfirst($row->check_group) }}</td><td>{{ $row->completed_count }}</td></tr>@empty<tr><td colspan="2">No completed checklist items yet.</td></tr>@endforelse
    </tbody></table></div>
    <h5 class="mt-4">Daily activity</h5><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Date</th><th>Completed items</th></tr></thead><tbody>
    @forelse($daily as $row)<tr><td>{{ \Carbon\Carbon::parse($row->completed_on)->format('d M Y') }}</td><td>{{ $row->completed_count }}</td></tr>@empty<tr><td colspan="2">No activity recorded in this period.</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection
