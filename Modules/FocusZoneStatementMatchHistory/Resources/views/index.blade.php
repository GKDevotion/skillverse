@extends('layouts.app')
@section('content')
<div class="container py-4"><a href="{{ route('focus-zone-supplier-statements.index') }}" class="btn btn-sm btn-outline-secondary mb-3">Back to statements</a><h1 class="h4">Match History · Statement #{{ $line->id }}</h1>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Date</th><th>Action</th><th>Invoice ID</th><th>Status change</th><th>Note</th></tr></thead><tbody>
@forelse($history as $item)<tr><td>{{ $item->created_at?->format('d M Y H:i') }}</td><td>{{ ucfirst(str_replace('_',' ',$item->action)) }}</td><td>{{ $item->invoice_id ? '#'.$item->invoice_id : '—' }}</td><td>{{ $item->old_status ?: '—' }} → {{ $item->new_status ?: '—' }}</td><td>{{ $item->note ?: '—' }}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-4">No match history recorded.</td></tr>@endforelse
</tbody></table></div><div class="card-body">{{ $history->links() }}</div></div></div>
@endsection
