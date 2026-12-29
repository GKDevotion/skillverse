@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">Learning Activity Practical Skill Confidence Reviews</h1><div class="card"><div class="card-body"><h2 class="h5">{{ $record->title ?: 'Untitled' }}</h2><p>{{ $record->review_notes ?: 'No notes provided.' }}</p><p>Rating: {{ $record->rating ?? 'Not rated' }}</p><p>Status: {{ $record->status }}</p></div></div></div>
@endsection
