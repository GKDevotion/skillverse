@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h1 class="h3 mb-1">Study Focus</h1><p class="text-muted mb-0">Record distraction-free learning sessions.</p></div>
        <div class="text-end"><div class="h4 mb-0">{{ number_format($todayMinutes) }} min</div><small class="text-muted">Today</small></div>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h5">Log a focus session</h2>
            <form method="POST" action="{{ route('study-focus.store') }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label">What did you study? (optional)</label>
                    <input name="label" class="form-control" maxlength="120" value="{{ old('label') }}" placeholder="e.g. HTML fundamentals">
                    @error('label')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Planned minutes</label>
                    <input type="number" name="planned_minutes" min="1" max="240" class="form-control" value="{{ old('planned_minutes', 25) }}" required>
                    @error('planned_minutes')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Completed minutes</label>
                    <input type="number" name="completed_minutes" min="1" max="240" class="form-control" value="{{ old('completed_minutes', 25) }}" required>
                    @error('completed_minutes')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-12"><button class="btn btn-primary">Save session</button></div>
            </form>
        </div>
    </div>

    <h2 class="h5 mb-3">Your recent sessions</h2>
    <div class="card border-0 shadow-sm"><div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Activity</th><th>Duration</th><th>Date</th></tr></thead>
            <tbody>
            @forelse($sessions as $session)
                <tr><td>{{ $session->label ?: 'Study session' }}</td><td>{{ $session->completed_minutes }} min</td><td>{{ $session->started_at?->format('d M Y, h:i A') }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-4">No sessions recorded yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
    <div class="mt-3">{{ $sessions->links() }}</div>
</div>
@endsection
