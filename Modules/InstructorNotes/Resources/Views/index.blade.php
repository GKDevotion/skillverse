@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>My Session Notes</h2>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@forelse($notes as $note)
<div class="card mb-2"><div class="card-body">
    <div class="d-flex justify-content-between"><strong>Booking #{{ $note->booking_id }}</strong><span class="badge {{ $note->learner_visible ? 'bg-info' : 'bg-secondary' }}">{{ $note->learner_visible ? 'Learner visible' : 'Private' }}</span></div>
    <p class="mt-2 mb-2">{{ \Illuminate\Support\Str::limit($note->notes, 180) }}</p>
    <a href="{{ route('instructor.notes.edit', $note->booking_id) }}" class="btn btn-sm btn-outline-primary">Edit notes</a>
</div></div>
@empty<div class="alert alert-light border">You have not added session notes yet. Open a booking to create notes.</div>@endforelse
{{ $notes->links() }}</div>
@endsection
