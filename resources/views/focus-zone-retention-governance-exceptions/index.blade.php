@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div><h1 class="h3 mb-1">Governance Exceptions</h1><p class="text-muted mb-0">Track governance issues through resolution.</p></div>
        <a class="btn btn-primary" href="{{ route('focus-zone-retention-governance-exceptions.create') }}">Record exception</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Title</th><th>Severity</th><th>Status</th><th>Identified</th><th>Target</th></tr></thead>
        <tbody>
        @forelse($items as $item)
            <tr><td>{{ $item->title }}<div class="small text-muted">{{ $item->reference_code }}</div></td><td>{{ ucfirst($item->severity) }}</td><td>{{ str_replace('_', ' ', ucfirst($item->status)) }}</td><td>{{ optional($item->identified_on)->format('d M Y') }}</td><td>{{ optional($item->target_resolution_date)->format('d M Y') }}</td></tr>
        @empty<tr><td colspan="5" class="text-center text-muted py-4">No exceptions recorded.</td></tr>@endforelse
        </tbody></table></div></div>
    <div class="mt-3">{{ $items->links() }}</div>
</div>
@endsection
