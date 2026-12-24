@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Unavailable Periods</h2><p class="text-muted">Record times when you cannot accept new sessions. This does not cancel or move existing bookings.</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card mb-4"><div class="card-body"><h5>Add unavailable period</h5>
<form method="POST" action="{{ route('instructor.time-off.store') }}" class="row g-3">@csrf
<div class="col-md-6"><label class="form-label">Starts</label><input type="datetime-local" name="starts_at" class="form-control" required value="{{ old('starts_at') }}">@error('starts_at')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><label class="form-label">Ends</label><input type="datetime-local" name="ends_at" class="form-control" required value="{{ old('ends_at') }}">@error('ends_at')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="col-12"><label class="form-label">Reason (optional)</label><input name="reason" class="form-control" maxlength="160" value="{{ old('reason') }}"></div>
<div class="col-12"><button class="btn btn-primary">Save period</button></div></form></div></div>
<h5>My unavailable periods</h5>
@forelse($periods as $period)
<div class="card mb-2"><div class="card-body d-flex justify-content-between flex-wrap gap-2"><div><strong>{{ $period->starts_at->format('d M Y, h:i A') }} – {{ $period->ends_at->format('d M Y, h:i A') }}</strong><div class="small text-muted">{{ $period->reason }}</div></div>
<form method="POST" action="{{ route('instructor.time-off.destroy',$period->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form></div></div>
@empty<p class="text-muted">No unavailable periods recorded.</p>@endforelse
{{ $periods->links() }}</div>
@endsection
