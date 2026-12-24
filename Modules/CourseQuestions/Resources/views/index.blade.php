@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">Course Questions & Answers</h1>
    <p class="text-muted">Ask questions and learn from other learners.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @auth
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <h2 class="h5">Ask a question</h2>
        <form method="POST" action="{{ route('course-questions.store', $courseId) }}">@csrf
            <input class="form-control mb-2" name="title" maxlength="180" placeholder="Question title" required>
            <textarea class="form-control mb-2" name="body" rows="3" maxlength="5000" placeholder="Add details..." required></textarea>
            <button class="btn btn-primary">Post question</button>
        </form>
    </div></div>
    @else <p><a href="{{ route('login') }}">Sign in</a> to ask or answer a question.</p> @endauth
    @forelse($questions as $question)
        <div class="card border-0 shadow-sm mb-3"><div class="card-body">
            <h2 class="h5">{{ $question->title }}</h2><p>{{ $question->body }}</p>
            <div class="border-top pt-3">
                @forelse($question->answers as $answer)
                    <div class="mb-2"><p class="mb-1">{{ $answer->body }}</p><small class="text-muted">{{ $answer->created_at->diffForHumans() }}</small></div>
                @empty <p class="text-muted small">No answers yet.</p> @endforelse
            </div>
            @auth
            <form method="POST" action="{{ route('course-questions.answer', [$courseId, $question]) }}" class="mt-3">@csrf
                <textarea class="form-control mb-2" name="body" rows="2" maxlength="5000" placeholder="Write an answer..." required></textarea>
                <button class="btn btn-sm btn-outline-primary">Answer</button>
            </form>
            @endauth
        </div></div>
    @empty <div class="alert alert-light border">No questions have been posted for this course.</div> @endforelse
    {{ $questions->links() }}
</div>
@endsection
