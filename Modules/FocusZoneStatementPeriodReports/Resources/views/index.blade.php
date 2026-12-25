@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">Supplier Statement Period Report</h1>
<form method="GET" class="card card-body mb-3"><div class="row g-2 align-items-end"><div class="col-md-4"><label class="form-label">From</label><input type="date" name="from" class="form-control" value="{{ $filters['from'] ?? '' }}"></div><div class="col-md-4"><label class="form-label">To</label><input type="date" name="to" class="form-control" value="{{ $filters['to'] ?? '' }}"></div><div class="col-md-4"><button class="btn btn-primary">Apply period</button></div></div></form>
<div class="card mb-3"><div class="card-header">Totals by currency</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Currency</th><th>Entries</th><th>Debits</th><th>Credits</th><th>Matched</th><th>Unmatched</th><th>Review</th></tr></thead><tbody>
@forelse($summary as $row)<tr><td>{{ $row->currency }}</td><td>{{ $row->entries }}</td><td>{{ number_format((float)$row->debits,2) }}</td><td>{{ number_format((float)$row->credits,2) }}</td><td>{{ $row->matched_count }}</td><td>{{ $row->unmatched_count }}</td><td>{{ $row->review_count }}</td></tr>@empty<tr><td colspan="7" class="text-center text-muted">No entries for this period.</td></tr>@endforelse
</tbody></table></div></div>
<div class="card"><div class="card-header">Daily activity (latest 120 currency/date rows)</div><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Date</th><th>Currency</th><th>Entries</th><th>Debits</th><th>Credits</th><th>Net debit</th></tr></thead><tbody>
@forelse($daily as $row)<tr><td>{{ \Illuminate\Support\Carbon::parse($row->statement_date)->format('d M Y') }}</td><td>{{ $row->currency }}</td><td>{{ $row->entries }}</td><td>{{ number_format((float)$row->debits,2) }}</td><td>{{ number_format((float)$row->credits,2) }}</td><td>{{ number_format((float)$row->debits-(float)$row->credits,2) }}</td></tr>@empty<tr><td colspan="6" class="text-center text-muted">No daily activity.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection
