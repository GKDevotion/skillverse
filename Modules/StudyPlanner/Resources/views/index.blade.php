@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">My Study Planner</h1>
    <p class="text-muted">Plan focused learning time and track completed sessions.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <form method="POST" action="{{ route('study-planner.store') }}">@csrf
            <div class="row g-2">
                <div class="col-md-4"><label class="form-label">Session title</label><input class="form-control" name="title" maxlength="160" required></div>
                <div class="col-md-3"><label class="form-label">Start date & time</label><input class="form-control" type="datetime-local" name="starts_at" required></div>
                <div class="col-md-2"><label class="form-label">Minutes</label><input class="form-control" type="number" name="duration_minutes" min="5" max="600" value="30" required></div>
                <div class="col-md-3"><label class="form-label">Course ID (optional)</label><input class="form-control" type="number" min="1" name="course_id"></div>
                <div class="col-12"><label class="form-label">Description (optional)</label><input class="form-control" name="description" maxlength="2000"></div>
                <div class="col-12"><button class="btn btn-primary">Schedule session</button></div>
            </div>
        </form>
    </div></div>
    <div class="card border-0 shadow-sm"><div class="list-group list-group-flush">
        @forelse($sessions as $session)
            <div class="list-group-item p-3 d-flex flex-wrap justify-content-between gap-3">
                <div><strong>{{ $session->title }}</strong><div class="small text-muted">{{ $session->starts_at->format('D, d M Y · h:i A') }} · {{ $session->duration_minutes }} minutes</div>
                    @if($session->description)<div class="mt-1">{{ $session->description }}</div>@endif
                    <span class="badge {{ $session->status === 'completed' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($session->status) }}</span>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    @if($session->status !== 'completed')
                    <form method="POST" action="{{ route('study-planner.complete', $session) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-success">Complete</button></form>
                    @endif
                    <form method="POST" action="{{ route('study-planner.destroy', $session) }}" onsubmit="return confirm('Remove this session?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form>
                </div>
            </div>
        @empty <div class="list-group-item text-muted">No sessions scheduled yet.</div> @endforelse
    </div></div>
    <div class="mt-3">{{ $sessions->links() }}</div>
</div>
@endsection
