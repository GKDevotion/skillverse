@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div><h1 class="h3 mb-1">My Focus Routines</h1><p class="text-muted mb-0">Create repeatable steps that help you begin focused work.</p></div>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h5">Create a routine</h2>
            <form method="POST" action="{{ route('focus-routines.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-5"><label class="form-label">Routine name</label><input class="form-control" name="name" maxlength="120" required value="{{ old('name') }}"></div>
                    <div class="col-md-4"><label class="form-label">Purpose (optional)</label><input class="form-control" name="purpose" maxlength="180" value="{{ old('purpose') }}"></div>
                    <div class="col-md-3"><label class="form-label">Duration (minutes)</label><input class="form-control" type="number" name="duration_minutes" min="1" max="240" value="{{ old('duration_minutes', 25) }}" required></div>
                    <div class="col-12"><label class="form-label">Steps (one per line, up to 12)</label><textarea class="form-control" name="steps_text" rows="4" maxlength="4000" placeholder="Clear your desk&#10;Close unrelated tabs&#10;Choose one task"></textarea></div>
                </div>
                <button class="btn btn-primary mt-3">Save routine</button>
            </form>
        </div>
    </div>

    <div class="row g-3">
        @forelse($routines as $routine)
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm"><div class="card-body">
                    <div class="d-flex justify-content-between gap-2"><h2 class="h5">{{ $routine->name }}</h2><span class="badge {{ $routine->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $routine->is_active ? 'Active' : 'Paused' }}</span></div>
                    @if($routine->purpose)<p class="text-muted">{{ $routine->purpose }}</p>@endif
                    <p class="small text-muted mb-2">{{ $routine->duration_minutes }} min · Completed {{ $routine->times_completed }} times</p>
                    @if($routine->steps)
                        <ol class="mb-3">@foreach($routine->steps as $step)<li>{{ $step }}</li>@endforeach</ol>
                    @endif
                    <div class="d-flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('focus-routines.complete', $routine) }}">@csrf<button class="btn btn-sm btn-primary">Mark completed</button></form>
                        <form method="POST" action="{{ route('focus-routines.toggle', $routine) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">{{ $routine->is_active ? 'Pause' : 'Activate' }}</button></form>
                        <form method="POST" action="{{ route('focus-routines.destroy', $routine) }}" onsubmit="return confirm('Delete this routine?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                    </div>
                </div></div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-light border">No routines yet. Create your first focus routine above.</div></div>
        @endforelse
    </div>
    <div class="mt-3">{{ $routines->links() }}</div>
</div>
@endsection
