@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h3">Session requests</h1>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@foreach($bookings as $booking)
<div class="card mb-3"><div class="card-body">
<p><strong>Learner #{{ $booking->learner_id }}</strong> · {{ optional($booking->slot)->starts_at?->format('d M Y, H:i') }} · {{ ucfirst($booking->status) }}</p>
<p>{{ $booking->learner_message }}</p>
<form method="POST" action="{{ route('instructor.session-requests.respond', $booking) }}" class="row g-2">@csrf @method('PATCH')
<div class="col-md-3"><select class="form-select" name="status"><option value="approved">Approve</option><option value="declined">Decline</option></select></div>
<div class="col-md-7"><input class="form-control" name="instructor_response" maxlength="2000" placeholder="Response (optional)"></div>
<div class="col-md-2"><button class="btn btn-primary">Save</button></div>
</form></div></div>
@endforeach
{{ $bookings->links() }}</div>
@endsection
