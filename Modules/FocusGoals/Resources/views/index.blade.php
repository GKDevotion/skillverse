@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">My Focus Goals</h1><p class="text-muted mb-4">Track your targets against the focus time you log.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-goals.store') }}" class="row g-3">@csrf
            <div class="col-md-5"><label class="form-label">Goal</label><input name="title" class="form-control" maxlength="120" required></div>
            <div class="col-md-3"><label class="form-label">Target minutes</label><input type="number" name="target_minutes" min="1" max="100000" class="form-control" required value="300"></div>
            <div class="col-md-3"><label class="form-label">Target date</label><input type="date" name="target_date" class="form-control"></div>
            <div class="col-md-1 d-flex align-items-end"><button class="btn btn-primary">Add</button></div>
        </form>
        @if($errors->any())<div class="text-danger small mt-2">{{ $errors->first() }}</div>@endif
    </div></div>
    <div class="row g-3">
    @forelse($goals as $goal)
        @php($done = (int) ($goal->completed_minutes ?? 0))
        @php($percent = $goal->target_minutes > 0 ? min(100, (int) floor($done * 100 / $goal->target_minutes)) : 0)
        <div class="col-md-6"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="d-flex justify-content-between"><h2 class="h6">{{ $goal->title }}</h2><span class="badge bg-light text-dark">{{ ucfirst($goal->status) }}</span></div>
            <p class="text-muted mb-2">{{ number_format($done) }} / {{ number_format($goal->target_minutes) }} minutes logged</p>
            <div class="progress mb-3" role="progressbar" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width: {{ $percent }}%">{{ $percent }}%</div></div>
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('focus-goals.update',$goal) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $goal->status === 'completed' ? 'active' : 'completed' }}"><button class="btn btn-sm btn-outline-success">{{ $goal->status === 'completed' ? 'Reopen' : 'Mark complete' }}</button></form>
                <form method="POST" action="{{ route('focus-goals.destroy',$goal) }}" onsubmit="return confirm('Delete this goal?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
            </div>
        </div></div></div>
    @empty<div class="col-12"><p class="text-muted">No focus goals yet.</p></div>@endforelse
    </div>
    <div class="mt-3">{{ $goals->links() }}</div>
</div>
@endsection
