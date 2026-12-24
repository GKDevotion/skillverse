@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Session Follow-up Resources</h2>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@forelse($items as $item)
<div class="card mb-2"><div class="card-body d-flex justify-content-between flex-wrap gap-2">
<div><strong>{{ $item->title }}</strong><div class="small text-muted">Booking #{{ $item->booking_id }} · {{ $item->is_visible ? 'Visible to learner' : 'Hidden' }}</div><a href="{{ $item->resource_url }}" target="_blank" rel="noopener noreferrer">{{ $item->resource_url }}</a></div>
<form method="POST" action="{{ route('instructor.follow-up.destroy',$item->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form>
</div></div>
@empty<p class="text-muted">No follow-up resources added.</p>@endforelse
{{ $items->links() }}</div>
@endsection
