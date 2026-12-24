@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h3">My session bookings</h1>
<table class="table table-striped"><thead><tr><th>Slot</th><th>Instructor</th><th>Status</th><th>Response</th></tr></thead><tbody>
@forelse($bookings as $booking)<tr><td>{{ optional($booking->slot)->starts_at?->format('d M Y, H:i') }}</td><td>#{{ optional($booking->slot)->instructor_id }}</td><td>{{ ucfirst($booking->status) }}</td><td>{{ $booking->instructor_response }}</td></tr>
@empty<tr><td colspan="4">No bookings yet.</td></tr>@endforelse
</tbody></table>{{ $bookings->links() }}</div>
@endsection
