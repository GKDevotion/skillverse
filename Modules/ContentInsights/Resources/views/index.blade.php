@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Content engagement insights</h1>
    <form class="row g-2 mb-4" method="GET"><div class="col-auto"><label class="form-label">From</label><input class="form-control" type="date" name="from" value="{{ $from->format('Y-m-d') }}"></div><div class="col-auto"><label class="form-label">To</label><input class="form-control" type="date" name="to" value="{{ $to->format('Y-m-d') }}"></div><div class="col-auto align-self-end"><button class="btn btn-primary">Apply</button></div></form>
    <div class="row g-3 mb-4"><div class="col-md-6"><div class="card card-body"><div class="text-muted">Recorded views</div><div class="h2 mb-0">{{ number_format($total) }}</div></div></div><div class="col-md-6"><div class="card card-body"><div class="text-muted">Distinct signed-in viewers</div><div class="h2 mb-0">{{ number_format($uniqueUsers) }}</div></div></div></div>
    <div class="card mb-4"><div class="card-header">Views by content type</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Type</th><th class="text-end">Views</th></tr></thead><tbody>@forelse($byType as $row)<tr><td>{{ ucfirst($row->content_type) }}</td><td class="text-end">{{ number_format($row->views) }}</td></tr>@empty<tr><td colspan="2">No data for this period.</td></tr>@endforelse</tbody></table></div></div>
    <div class="card"><div class="card-header">Most viewed content references</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Type</th><th>Content ID</th><th class="text-end">Views</th></tr></thead><tbody>@forelse($popular as $row)<tr><td>{{ ucfirst($row->content_type) }}</td><td>{{ $row->content_id }}</td><td class="text-end">{{ number_format($row->views) }}</td></tr>@empty<tr><td colspan="3">No data for this period.</td></tr>@endforelse</tbody></table></div></div>
</div>
@endsection
