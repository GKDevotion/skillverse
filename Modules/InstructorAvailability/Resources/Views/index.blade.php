@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">My availability</h1>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif

    <div class="card mb-4"><div class="card-body">
        <h2 class="h5">Add a time slot</h2>
        <form method="POST" action="{{ route('instructor.availability.store') }}" class="row g-3">
            @csrf
            <div class="col-md-6"><label class="form-label">Starts</label><input class="form-control" type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" required></div>
            <div class="col-md-6"><label class="form-label">Ends</label><input class="form-control" type="datetime-local" name="ends_at" value="{{ old('ends_at') }}" required></div>
            <div class="col-md-4"><label class="form-label">Capacity</label><input class="form-control" type="number" name="capacity" min="1" max="50" value="{{ old('capacity', 1) }}" required></div>
            <div class="col-md-4"><label class="form-label">Meeting type</label><select class="form-select" name="meeting_type"><option value="online">Online</option><option value="in_person">In person</option></select></div>
            <div class="col-md-4"><label class="form-label">HTTPS meeting URL (online)</label><input class="form-control" type="url" name="meeting_url" value="{{ old('meeting_url') }}"></div>
            <div class="col-12"><label class="form-label">Private note</label><textarea class="form-control" name="instructor_note" rows="2">{{ old('instructor_note') }}</textarea></div>
            <div class="col-12"><button class="btn btn-primary">Save availability</button></div>
        </form>
    </div></div>

    <h2 class="h5">Scheduled slots</h2>
    <div class="table-responsive"><table class="table table-striped align-middle">
        <thead><tr><th>Starts</th><th>Ends</th><th>Capacity</th><th>Type</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($slots as $slot)
            <tr><td>{{ $slot->starts_at->format('d M Y, H:i') }}</td><td>{{ $slot->ends_at->format('H:i') }}</td><td>{{ $slot->capacity }}</td><td>{{ str_replace('_', ' ', $slot->meeting_type) }}</td><td>{{ ucfirst($slot->status) }}</td><td>@if($slot->status === 'open')<form method="POST" action="{{ route('instructor.availability.destroy', $slot) }}" onsubmit="return confirm('Remove this slot?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form>@endif</td></tr>
        @empty <tr><td colspan="6">No availability slots yet.</td></tr> @endforelse
        </tbody>
    </table></div>
    {{ $slots->links() }}
</div>
@endsection
