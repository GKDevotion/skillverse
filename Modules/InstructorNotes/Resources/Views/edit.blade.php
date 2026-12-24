@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:850px"><h2>Session Notes</h2><p class="text-muted">Booking #{{ $session->id }}. Notes are private by default.</p>
<form method="POST" action="{{ route('instructor.notes.save',$session->id) }}">@csrf
<div class="mb-3"><label class="form-label">Notes</label><textarea name="notes" rows="9" class="form-control" required>{{ old('notes',$note->notes ?? '') }}</textarea>@error('notes')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="learner_visible" value="1" id="learner_visible" @checked(old('learner_visible',$note->learner_visible ?? false))><label class="form-check-label" for="learner_visible">Allow the learner to view these notes</label></div>
<button class="btn btn-primary">Save notes</button> <a href="{{ route('instructor.notes') }}" class="btn btn-outline-secondary">Cancel</a>
</form></div>
@endsection
