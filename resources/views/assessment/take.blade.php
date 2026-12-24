@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:900px">
    <h1 class="h3">{{ $quiz->title }}</h1>
    @if($quiz->instructions)<p class="text-muted">{{ $quiz->instructions }}</p>@endif
    <form method="POST" action="{{ route('assessment.submit',$quiz) }}">
        @csrf
        @foreach($questions as $question)
            <section class="card border-0 shadow-sm mb-3"><div class="card-body">
                <h2 class="h6">{{ $loop->iteration }}. {{ $question->question_text }}</h2>
                @foreach($question->options as $option)
                    <label class="d-flex gap-2 align-items-start py-2"><input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}"> <span>{{ $option->option_text }}</span></label>
                @endforeach
            </div></section>
        @endforeach
        <button class="btn btn-primary" onclick="return confirm('Submit your answers now?')">Submit quiz</button>
    </form>
</div>
@endsection
