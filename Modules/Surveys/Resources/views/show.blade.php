@extends('layouts.app')
@section('content')
<div class="container py-4"><div class="row justify-content-center"><div class="col-lg-8">
    <h1 class="h3">{{ $survey->title }}</h1><p class="text-muted">{{ $survey->description }}</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('surveys.submit', $survey) }}" class="card border-0 shadow-sm"><div class="card-body">@csrf
        @foreach($survey->questions ?? [] as $question)
            <div class="mb-3"><label class="form-label">{{ $question['label'] }}</label>
                @if(($question['type'] ?? 'text') === 'choice')
                    <select class="form-select" name="answers[{{ $question['key'] }}]" required><option value="">Choose...</option>@foreach($question['options'] as $option)<option value="{{ $option }}">{{ $option }}</option>@endforeach</select>
                @else
                    <textarea class="form-control" name="answers[{{ $question['key'] }}]" rows="3" maxlength="2000" required></textarea>
                @endif
            </div>
        @endforeach
        <button class="btn btn-primary">Submit feedback</button>
    </div></form>
</div></div></div>
@endsection
