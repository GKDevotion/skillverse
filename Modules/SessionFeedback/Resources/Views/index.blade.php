@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h3">Session feedback</h1>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@forelse($bookings as $booking)
<div class="card mb-3"><div class="card-body">
<h2 class="h5">Session with instructor #{{ optional($booking->slot)->instructor_id }}</h2>
<p>{{ optional($booking->slot)->starts_at?->format('d M Y, H:i') }}</p>
<form method="POST" action="{{ route('session-feedback.store', $booking) }}">@csrf
<label class="form-label">Rating</label><select class="form-select mb-2" name="rating" required><option value="">Choose rating</option>@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }} / 5</option>@endfor</select>
<label class="form-label">Feedback</label><textarea class="form-control mb-2" name="feedback" maxlength="3000"></textarea>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_public" value="1" id="public-{{ $booking->id }}"><label class="form-check-label" for="public-{{ $booking->id }}">Allow this feedback to be shown publicly</label></div>
<button class="btn btn-primary">Submit feedback</button></form>
</div></div>
@empty<p>No completed sessions are waiting for feedback.</p>@endforelse
{{ $bookings->links() }}</div>
@endsection
