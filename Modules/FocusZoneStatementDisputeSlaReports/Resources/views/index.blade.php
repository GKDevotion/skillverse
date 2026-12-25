@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">Statement Dispute SLA Overview</h1>
<div class="row g-3 my-2"><div class="col-md-4"><div class="card card-body"><small>Response overdue</small><strong class="h3">{{ $responseOverdue }}</strong></div></div><div class="col-md-4"><div class="card card-body"><small>Resolution overdue</small><strong class="h3">{{ $resolutionOverdue }}</strong></div></div><div class="col-md-4"><div class="card card-body"><small>Due in next 3 days</small><strong class="h3">{{ $upcoming }}</strong></div></div></div>
<div class="table-responsive card"><table class="table mb-0"><thead><tr><th>Case</th><th>Priority</th><th>Status</th><th>Response due</th><th>Resolution due</th></tr></thead><tbody>
@forelse($cases as $case)<tr><td><a href="{{ route('focus-zone-statement-disputes.show',$case) }}">{{ $case->case_number }}</a></td><td>{{ ucfirst($case->sla_priority??'standard') }}</td><td>{{ ucfirst(str_replace('_',' ',$case->status)) }}</td><td>{{ $case->response_due_at?->format('d M Y H:i')??'—' }}</td><td>{{ $case->resolution_due_at?->format('d M Y H:i')??'—' }}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-4">No upcoming or overdue SLA targets.</td></tr>@endforelse
</tbody></table></div><div class="mt-3">{{ $cases->links() }}</div></div>
@endsection
