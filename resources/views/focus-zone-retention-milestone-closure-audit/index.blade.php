@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div><h1 class="h3 mb-1">Milestone Closure Audit Overview</h1><p class="text-muted mb-0">A personal summary of closure approval requests and recorded exceptions.</p></div>
        <a class="btn btn-outline-primary" href="{{ route('focus-zone.retention.milestone.closure-audit.export') }}">Export CSV</a>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-6"><div class="card h-100"><div class="card-header">Approval requests</div><div class="card-body">
            @if(!$approvalsExists)<p class="text-muted mb-0">Install Package 244 migration to display approval metrics.</p>@elseif($approvalCounts->isEmpty())<p class="text-muted mb-0">No approval requests recorded.</p>@else
                @foreach(['pending','approved','rejected','needs_changes'] as $status)<div class="d-flex justify-content-between border-bottom py-2"><span>{{ ucwords(str_replace('_',' ',$status)) }}</span><strong>{{ $approvalCounts[$status] ?? 0 }}</strong></div>@endforeach
            @endif
        </div></div></div>
        <div class="col-md-6"><div class="card h-100"><div class="card-header">Closure exceptions</div><div class="card-body">
            @if(!$exceptionsExists)<p class="text-muted mb-0">Install Package 245 migration to display exception metrics.</p>@elseif($exceptionCounts->isEmpty())<p class="text-muted mb-0">No closure exceptions recorded.</p>@else
                @foreach(['open','under_review','resolved','accepted'] as $status)<div class="d-flex justify-content-between border-bottom py-2"><span>{{ ucwords(str_replace('_',' ',$status)) }}</span><strong>{{ $exceptionCounts[$status] ?? 0 }}</strong></div>@endforeach
            @endif
        </div></div></div>
    </div>
    <div class="card mb-3"><div class="card-header">Recent approval requests</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Milestone</th><th>Request</th><th>Status</th><th>Created</th></tr></thead><tbody>
        @forelse($recentApprovals as $row)<tr><td>#{{ $row->milestone_id }}</td><td>{{ $row->request_title }}</td><td>{{ ucwords(str_replace('_',' ',$row->status)) }}</td><td>{{ $row->created_at }}</td></tr>@empty<tr><td colspan="4" class="text-muted text-center py-3">No approval records.</td></tr>@endforelse
    </tbody></table></div></div>
    <div class="card"><div class="card-header">Recent closure exceptions</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Milestone</th><th>Title</th><th>Type</th><th>Status</th><th>Created</th></tr></thead><tbody>
        @forelse($recentExceptions as $row)<tr><td>#{{ $row->milestone_id }}</td><td>{{ $row->title }}</td><td>{{ ucwords(str_replace('_',' ',$row->exception_type)) }}</td><td>{{ ucwords(str_replace('_',' ',$row->status)) }}</td><td>{{ $row->created_at }}</td></tr>@empty<tr><td colspan="5" class="text-muted text-center py-3">No exception records.</td></tr>@endforelse
    </tbody></table></div></div>
</div>
@endsection
