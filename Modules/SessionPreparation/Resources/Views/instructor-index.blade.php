@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Session Preparation Items</h2>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@forelse($items as $item)
<div class="card mb-2"><div class="card-body"><strong>{{ $item->title }}</strong><div class="small text-muted">Booking #{{ $item->booking_id }} · Learner #{{ $item->learner_id }}</div><p class="mb-2">{{ $item->instructions }}</p><form method="POST" action="{{ route('instructor.session-preparation.destroy',$item->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form></div></div>
@empty<p class="text-muted">No preparation items have been shared.</p>@endforelse
{{ $items->links() }}</div>
@endsection
