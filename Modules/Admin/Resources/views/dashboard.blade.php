@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4"><div><h1 class="h3">SkillVerse administration</h1><p class="text-muted mb-0">Platform overview</p></div><a class="btn btn-outline-primary" href="{{ route('admin.module.settings') }}">Platform settings</a></div>
    <div class="row g-3">
        <div class="col-sm-6 col-xl-3"><div class="card card-body"><span class="text-muted">Registered users</span><strong class="display-6">{{ number_format($summary['users']) }}</strong></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card card-body"><span class="text-muted">Published articles</span><strong class="display-6">{{ $summary['published_content'] === null ? '—' : number_format($summary['published_content']) }}</strong></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card card-body"><span class="text-muted">Courses</span><strong class="display-6">{{ $summary['courses'] === null ? '—' : number_format($summary['courses']) }}</strong></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card card-body"><span class="text-muted">Published events</span><strong class="display-6">{{ $summary['events'] === null ? '—' : number_format($summary['events']) }}</strong></div></div>
    </div>
    <h2 class="h5 mt-5">Recent admin activity</h2><div class="table-responsive"><table class="table"><thead><tr><th>Action</th><th>Admin</th><th>Date</th></tr></thead><tbody>@forelse($recentLogs as $log)<tr><td>{{ $log->action }}</td><td>{{ $log->user->name ?? 'Deleted user' }}</td><td>{{ $log->created_at->format('d M Y H:i') }}</td></tr>@empty<tr><td colspan="3" class="text-muted">No audit activity recorded yet.</td></tr>@endforelse</tbody></table></div>
</div>
@endsection
