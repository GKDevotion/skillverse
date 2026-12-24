@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:950px">
    <h1 class="h3">My Learning Goals</h1><p class="text-muted">Set a target and keep track of your learning progress.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('goals.store') }}" class="card card-body mb-4">@csrf
        <h2 class="h5">Create a goal</h2>
        <div class="row g-2">
            <div class="col-md-4"><label class="form-label">Goal name</label><input class="form-control" name="title" maxlength="191" required></div>
            <div class="col-md-3"><label class="form-label">Type</label><select class="form-select" name="goal_type">@foreach(['weekly_minutes'=>'Learning minutes','courses'=>'Courses','lessons'=>'Lessons','custom'=>'Custom'] as $v=>$label)<option value="{{ $v }}">{{ $label }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label">Target</label><input class="form-control" type="number" min="1" max="100000" name="target_value" value="60" required></div>
            <div class="col-md-3"><label class="form-label">Start date</label><input class="form-control" type="date" name="period_start" value="{{ now()->toDateString() }}" required></div>
            <div class="col-md-3"><label class="form-label">End date</label><input class="form-control" type="date" name="period_end" value="{{ now()->addDays(6)->toDateString() }}" required></div>
        </div>
        <div class="mt-3"><button class="btn btn-primary">Add Goal</button></div>
    </form>
    @forelse($goals as $goal)
        <div class="card mb-3"><div class="card-body">
            <div class="d-flex justify-content-between"><div><h2 class="h5 mb-1">{{ $goal->title }}</h2><small class="text-muted">{{ ucfirst(str_replace('_',' ',$goal->goal_type)) }} · {{ $goal->period_start->format('d M') }} – {{ $goal->period_end->format('d M Y') }}</small></div><strong>{{ $goal->progress_percent }}%</strong></div>
            <div class="progress my-3" role="progressbar" aria-valuenow="{{ $goal->progress_percent }}" aria-valuemin="0" aria-valuemax="100" style="height:10px"><div class="progress-bar" style="width:{{ $goal->progress_percent }}%"></div></div>
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-2">
                <form method="POST" action="{{ route('goals.progress',$goal) }}" class="d-flex gap-2 align-items-end">@csrf @method('PATCH')
                    <div><label class="form-label small">Current progress</label><input class="form-control form-control-sm" type="number" min="0" max="100000" name="current_value" value="{{ $goal->current_value }}" style="width:130px"></div>
                    <button class="btn btn-sm btn-outline-primary">Update</button>
                </form>
                <span class="text-muted small">{{ $goal->current_value }} / {{ $goal->target_value }}</span>
                <form method="POST" action="{{ route('goals.destroy',$goal) }}" onsubmit="return confirm('Remove this goal?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form>
            </div>
        </div></div>
    @empty<div class="alert alert-light border">You have not created a learning goal yet.</div>@endforelse
</div>
@endsection
