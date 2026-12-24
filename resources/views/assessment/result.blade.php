@extends('layouts.app')
@section('content')
<div class="container py-5" style="max-width:700px">
    <div class="card border-0 shadow-sm"><div class="card-body p-4 text-center">
        <p class="text-muted mb-1">Quiz result</p><h1 class="display-4 fw-semibold">{{ $attempt->percentage }}%</h1>
        <span class="badge {{ $attempt->passed ? 'bg-success' : 'bg-secondary' }}">{{ $attempt->passed ? 'Passed' : 'Keep practising' }}</span>
        <p class="mt-3 mb-0">{{ $attempt->score_points }} of {{ $attempt->total_points }} points</p>
        <a href="{{ route('assessment.index',$attempt->quiz->course) }}" class="btn btn-primary mt-4">Back to quizzes</a>
    </div></div>
</div>
@endsection
