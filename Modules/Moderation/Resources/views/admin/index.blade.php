@extends('layouts.app')
@section('content')
<div class="container py-4">
<h1 class="h3 mb-3">Content moderation</h1>
@if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
<form class="mb-3"><select name="status" class="form-select" style="max-width:220px" onchange="this.form.submit()">
<option value="">All reports</option>
@foreach(['open','under_review','resolved','dismissed'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach
</select></form>
<div class="table-responsive"><table class="table table-striped align-middle">
<thead><tr><th>Reported by</th><th>Target</th><th>Reason</th><th>Status / action</th></tr></thead><tbody>
@forelse($reports as $report)<tr>
<td>{{ $report->reporter?->name }}</td><td>{{ $report->target_type }} #{{ $report->target_id }}<br><small>{{ $report->details }}</small></td>
<td>{{ ucfirst($report->reason) }}</td><td>
<form method="POST" action="{{ route('admin.moderation.update',$report) }}" class="d-flex flex-column gap-2">
@csrf @method('PATCH')
<select name="status" class="form-select form-select-sm">@foreach(['under_review','resolved','dismissed'] as $s)<option value="{{ $s }}" @selected($report->status===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach</select>
<input name="moderator_note" class="form-control form-control-sm" value="{{ $report->moderator_note }}" placeholder="Moderator note">
<button class="btn btn-sm btn-primary">Update</button></form></td></tr>
@empty<tr><td colspan="4">No reports found.</td></tr>@endforelse
</tbody></table></div>{{ $reports->links() }}
</div>
@endsection
