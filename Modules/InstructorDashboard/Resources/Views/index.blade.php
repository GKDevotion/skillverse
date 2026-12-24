@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h1 class="h3 mb-1">Instructor dashboard</h1><p class="text-muted mb-0">A snapshot of your teaching activity.</p></div>
        <a href="{{ route('instructor.availability.index') }}" class="btn btn-primary">Manage availability</a>
    </div>
    <div class="row g-3 mb-4">
        @foreach([['Pending requests',$stats['pending']],['Approved sessions',$stats['approved']],['Completed sessions',$stats['completed']],['Cancelled sessions',$stats['cancelled']],['Upcoming slots',$stats['upcoming_slots']]] as [$label,$value])
            <div class="col-6 col-lg"><div class="card h-100"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="display-6">{{ $value }}</div></div></div></div>
        @endforeach
    </div>
    <div class="card"><div class="card-header bg-white"><h2 class="h5 mb-0">Recent bookings</h2></div>
        <div class="table-responsive"><table class="table mb-0 align-middle">
            <thead><tr><th>Session</th><th>Learner</th><th>Status</th><th>Requested</th></tr></thead><tbody>
            @forelse($recentBookings as $booking)
                <tr><td>{{ optional($booking->slot)->starts_at?->format('d M Y, H:i') ?? 'Slot unavailable' }}</td><td>#{{ $booking->learner_id }}</td><td>{{ ucfirst($booking->status) }}</td><td>{{ $booking->created_at?->format('d M Y') }}</td></tr>
            @empty<tr><td colspan="4" class="text-center py-4">No bookings yet.</td></tr>@endforelse
            </tbody></table></div>
    </div>
    <div class="mt-3 d-flex flex-wrap gap-2">
        <a class="btn btn-outline-primary" href="{{ route('instructor.session-requests.index') }}">Review requests</a>
        <a class="btn btn-outline-primary" href="{{ route('instructor-messaging.index') }}">Messages</a>
        <a class="btn btn-outline-primary" href="{{ route('session-feedback.index') }}">Session feedback</a>
    </div>
</div>
@endsection
