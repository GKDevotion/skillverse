@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">My Distraction Triggers</h1>
    <p class="text-muted mb-4">Notice recurring situations that interrupt your focus. Entries remain private to your account.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <h2 class="h5">Record a trigger</h2>
        <form method="POST" action="{{ route('distraction-triggers.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Trigger</label><input class="form-control" name="trigger_name" maxlength="120" required></div>
                <div class="col-md-2"><label class="form-label">Type</label><select class="form-select" name="trigger_type" required>@foreach(['environment','device','people','task','energy','time','other'] as $type)<option value="{{ $type }}">{{ ucfirst($type) }}</option>@endforeach</select></div>
                <div class="col-md-2"><label class="form-label">Occurrences</label><input class="form-control" type="number" name="occurrences" min="1" max="1000" value="1" required></div>
                <div class="col-md-4"><label class="form-label">Date noticed</label><input class="form-control" type="date" name="noticed_on" value="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" required></div>
                <div class="col-12"><label class="form-label">Notes (optional)</label><textarea class="form-control" name="details" rows="2" maxlength="2000"></textarea></div>
            </div>
            <button class="btn btn-primary mt-3">Save trigger</button>
        </form>
    </div></div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5">Recorded triggers</h2>
        @forelse($triggers as $trigger)
            <div class="d-flex justify-content-between align-items-start border-bottom py-3 gap-3">
                <div><strong>{{ $trigger->trigger_name }}</strong> <span class="badge bg-light text-dark">{{ ucfirst($trigger->trigger_type) }}</span>
                    <div class="small text-muted">{{ $trigger->noticed_on->format('d M Y') }} · {{ $trigger->occurrences }} occurrence(s) · {{ $trigger->is_active ? 'Active' : 'Paused' }}</div>
                    @if($trigger->details)<div class="mt-1">{{ $trigger->details }}</div>@endif
                </div>
                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('distraction-triggers.toggle', $trigger) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">{{ $trigger->is_active ? 'Pause' : 'Activate' }}</button></form>
                    <form method="POST" action="{{ route('distraction-triggers.destroy', $trigger) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                </div>
            </div>
        @empty <p class="text-muted mb-0">No triggers recorded yet.</p> @endforelse
        <div class="mt-3">{{ $triggers->links() }}</div>
    </div></div>
</div>
@endsection
