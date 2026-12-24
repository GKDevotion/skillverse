@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Session Reschedule Requests</h2>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<h5 class="mt-4">Requests I Sent</h5>
@forelse($requests as $item)
<div class="card mb-2"><div class="card-body"><strong>Booking #{{ $item->booking_id }}</strong> <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span><div>Proposed: {{ $item->proposed_starts_at->format('d M Y, h:i A') }}</div><small class="text-muted">{{ $item->reason }}</small></div></div>
@empty<p class="text-muted">No requests sent.</p>@endforelse
{{ $requests->links() }}
<h5 class="mt-4">Requests for My Sessions</h5>
@forelse($asInstructor as $item)
<div class="card mb-2"><div class="card-body"><strong>Booking #{{ $item->booking_id }}</strong> <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span><div>Proposed: {{ $item->proposed_starts_at->format('d M Y, h:i A') }}</div><div class="small text-muted">{{ $item->reason }}</div>
@if($item->status === 'pending')<form method="POST" action="{{ route('session-reschedule.respond',$item->id) }}" class="d-flex flex-wrap gap-2 mt-2">@csrf<textarea name="response_note" class="form-control" placeholder="Optional response note" rows="1"></textarea><button name="decision" value="accepted" class="btn btn-sm btn-success">Accept request</button><button name="decision" value="declined" class="btn btn-sm btn-outline-danger">Decline</button></form>@endif
</div></div>
@empty<p class="text-muted">No incoming requests.</p>@endforelse
{{ $asInstructor->links() }}
</div>
@endsection
