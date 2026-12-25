@extends('layouts.app')
@section('content')
<div class="container py-4"><div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h4">Statement Disputes</h1><a class="btn btn-primary" href="{{ route('focus-zone-statement-disputes.create') }}">Open dispute</a></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="table-responsive card"><table class="table mb-0"><thead><tr><th>Case</th><th>Statement row</th><th>Reason</th><th>Priority</th><th>Status</th><th>Target date</th></tr></thead><tbody>
@forelse($cases as $case)<tr><td><a href="{{ route('focus-zone-statement-disputes.show',$case) }}">{{ $case->case_number }}</a></td><td>#{{ $case->statement_line_id }}</td><td>{{ ucfirst(str_replace('_',' ',$case->reason)) }}</td><td>{{ ucfirst($case->priority) }}</td><td>{{ ucfirst(str_replace('_',' ',$case->status)) }}</td><td>{{ $case->target_resolution_on?->format('d M Y') ?: '—' }}</td></tr>@empty<tr><td colspan="6" class="text-center text-muted py-4">No dispute cases recorded.</td></tr>@endforelse
</tbody></table></div><div class="mt-3">{{ $cases->links() }}</div></div>
@endsection
