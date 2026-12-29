@extends('layouts.app')
@section('content')<div class="container py-4"><h1 class="h4">Learner Practice Feedback Usefulness Assessments</h1><div class="card card-body"><h2 class="h5">{{ $record->title ?: 'Untitled' }}</h2><p>{{ $record->review_notes }}</p><p>Rating: {{ $record->rating ?? '—' }}</p><p>Status: {{ $record->status }}</p></div></div>@endsection
