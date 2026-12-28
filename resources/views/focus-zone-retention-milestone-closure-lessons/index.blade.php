@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Milestone Closure Lessons Learned</h1>
    <p class="text-muted">Capture useful outcomes and improvements from completed milestone work.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="card mb-4"><div class="card-header">Add a lesson</div><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.milestone.closure-lessons.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label">Milestone ID</label><input class="form-control" type="number" min="1" name="milestone_id" required></div>
                <div class="col-md-4"><label class="form-label">Title</label><input class="form-control" name="title" maxlength="180" required></div>
                <div class="col-md-3"><label class="form-label">Lesson type</label><select class="form-select" name="lesson_type">@foreach(['success','challenge','improvement','process'] as $type)<option value="{{ $type }}">{{ ucfirst($type) }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">Impact</label><select class="form-select" name="impact_level">@foreach(['low','medium','high'] as $level)<option value="{{ $level }}">{{ ucfirst($level) }}</option>@endforeach</select></div>
                <div class="col-12"><label class="form-label">Lesson details</label><textarea class="form-control" name="lesson_detail" rows="3" required></textarea></div>
                <div class="col-12"><label class="form-label">Recommended action</label><textarea class="form-control" name="recommended_action" rows="2"></textarea></div>
                <div class="col-12"><label class="form-check-label"><input class="form-check-input me-2" type="checkbox" name="share_with_team" value="1"> Mark as suitable for team sharing (does not publish it)</label></div>
                <div class="col-12"><button class="btn btn-primary">Save lesson</button></div>
            </div>
        </form>
    </div></div>
    <div class="row g-3">
        @forelse($records as $record)<div class="col-lg-6"><div class="card h-100"><div class="card-body">
            <div class="d-flex justify-content-between"><span class="badge bg-secondary">{{ ucfirst($record->lesson_type) }}</span><span class="small text-muted">Milestone #{{ $record->milestone_id }}</span></div>
            <h2 class="h5 mt-3">{{ $record->title }}</h2><p>{{ $record->lesson_detail }}</p>
            @if($record->recommended_action)<p class="small"><strong>Recommended action:</strong> {{ $record->recommended_action }}</p>@endif
            <div class="small text-muted">Impact: {{ ucfirst($record->impact_level) }} · {{ $record->share_with_team ? 'Marked for team sharing' : 'Personal' }}</div>
            <form class="mt-3" method="POST" action="{{ route('focus-zone.retention.milestone.closure-lessons.destroy',$record) }}" onsubmit="return confirm('Delete this lesson?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </div></div></div>@empty<div class="col-12"><div class="alert alert-light">No lessons learned have been added yet.</div></div>@endforelse
    </div>
    <div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
