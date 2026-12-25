@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Distraction Prevention Action Plans</h1>
    <p class="text-muted mb-4">Turn your prevention ideas into specific actions you can practise.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <h2 class="h5">Create an action plan</h2>
        <form method="POST" action="{{ route('distraction-action-plans.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-5"><label class="form-label">Action title</label><input class="form-control" name="title" maxlength="150" required></div>
                <div class="col-md-4"><label class="form-label">When will you use it?</label><input class="form-control" name="when_to_use" maxlength="180" placeholder="When I start checking my phone"></div>
                <div class="col-md-3"><label class="form-label">Start date</label><input class="form-control" type="date" name="start_date" value="{{ now()->toDateString() }}" required></div>
                <div class="col-md-9"><label class="form-label">What will you do?</label><textarea class="form-control" name="action_description" rows="2" maxlength="3000"></textarea></div>
                <div class="col-md-3"><label class="form-label">Review date (optional)</label><input class="form-control" type="date" name="review_date"></div>
            </div>
            <button class="btn btn-primary mt-3">Save action plan</button>
        </form>
    </div></div>
    <div class="row g-3">
        @forelse($plans as $plan)
            <div class="col-lg-6"><div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="d-flex justify-content-between gap-2"><h2 class="h5">{{ $plan->title }}</h2><span class="badge bg-light text-dark">{{ ucfirst($plan->status) }}</span></div>
                @if($plan->when_to_use)<p class="small text-muted mb-1">Trigger: {{ $plan->when_to_use }}</p>@endif
                @if($plan->action_description)<p>{{ $plan->action_description }}</p>@endif
                <p class="small text-muted">Started {{ $plan->start_date->format('d M Y') }} · Practised {{ $plan->completion_count }} time(s) @if($plan->review_date) · Review {{ $plan->review_date->format('d M Y') }}@endif</p>
                <div class="d-flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('distraction-action-plans.complete', $plan) }}">@csrf<button class="btn btn-sm btn-primary">Record practice</button></form>
                    <form method="POST" action="{{ route('distraction-action-plans.status', $plan) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $plan->status === 'active' ? 'paused' : 'active' }}"><button class="btn btn-sm btn-outline-secondary">{{ $plan->status === 'active' ? 'Pause' : 'Activate' }}</button></form>
                    <form method="POST" action="{{ route('distraction-action-plans.status', $plan) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="completed"><button class="btn btn-sm btn-outline-success">Complete plan</button></form>
                    <form method="POST" action="{{ route('distraction-action-plans.destroy', $plan) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                </div>
            </div></div></div>
        @empty<div class="col-12"><p class="text-muted">No action plans created yet.</p></div>@endforelse
    </div>
    <div class="mt-3">{{ $plans->links() }}</div>
</div>
@endsection
