@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Prepare for Your Sessions</h2>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@forelse($items as $item)
<div class="card mb-2"><div class="card-body d-flex justify-content-between flex-wrap gap-3"><div><strong>{{ $item->title }}</strong><div class="small text-muted">Booking #{{ $item->booking_id }}</div><p class="mb-0 mt-2">{{ $item->instructions }}</p></div>
@if($item->is_completed)<span class="badge bg-success align-self-start">Completed</span>@else<form method="POST" action="{{ route('learner.session-preparation.complete',$item->id) }}">@csrf<button class="btn btn-sm btn-primary">Mark complete</button></form>@endif
</div></div>
@empty<div class="alert alert-light border">No preparation checklist items yet.</div>@endforelse
{{ $items->links() }}</div>
@endsection
