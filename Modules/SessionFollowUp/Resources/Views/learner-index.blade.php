@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Resources From My Sessions</h2>
@forelse($items as $item)
<div class="card mb-3"><div class="card-body"><h5>{{ $item->title }}</h5><p>{{ $item->description }}</p><a href="{{ $item->resource_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">Open resource</a><small class="text-muted ms-2">Booking #{{ $item->booking_id }}</small></div></div>
@empty<div class="alert alert-light border">Your instructors have not shared any resources yet.</div>@endforelse
{{ $items->links() }}</div>
@endsection
