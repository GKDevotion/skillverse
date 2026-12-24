@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3">Book an instructor session</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="row g-3">@forelse($slots as $slot)
        <div class="col-md-6"><div class="card h-100"><div class="card-body">
            <h2 class="h5">Instructor #{{ $slot->instructor_id }}</h2>
            <p>{{ $slot->starts_at->format('d M Y, H:i') }} – {{ $slot->ends_at->format('H:i') }}</p>
            <p>{{ ucfirst(str_replace('_', ' ', $slot->meeting_type)) }} · {{ max(0, $slot->capacity - $slot->approved_bookings_count) }} places remaining</p>
            <form method="POST" action="{{ route('instructor-sessions.book', $slot) }}">@csrf
                <textarea class="form-control mb-2" name="learner_message" maxlength="2000" placeholder="What would you like help with?"></textarea>
                <button class="btn btn-primary" @disabled($slot->approved_bookings_count >= $slot->capacity)>Request booking</button>
            </form>
        </div></div></div>
    @empty <p>No open sessions are currently available.</p>@endforelse</div>
    {{ $slots->links() }}
</div>
@endsection
