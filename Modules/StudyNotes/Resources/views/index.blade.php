@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div><h1 class="h3 mb-1">My Study Notes</h1><p class="text-muted mb-0">Keep private notes while you learn.</p></div>
    </div>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <h2 class="h5">Create a note</h2>
        <form method="POST" action="{{ route('study-notes.store') }}">@csrf
            <div class="mb-3"><label class="form-label">Title</label><input class="form-control" name="title" maxlength="160" required value="{{ old('title') }}"></div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Course ID (optional)</label><input class="form-control" type="number" min="1" name="course_id" value="{{ old('course_id') }}"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Lesson ID (optional)</label><input class="form-control" type="number" min="1" name="lesson_id" value="{{ old('lesson_id') }}"></div>
            </div>
            <div class="mb-3"><label class="form-label">Note</label><textarea class="form-control" name="body" rows="4" maxlength="30000" required>{{ old('body') }}</textarea></div>
            <button class="btn btn-primary">Save note</button>
        </form>
    </div></div>
    <div class="row g-3">
        @forelse($notes as $note)
            <div class="col-12"><div class="card border-0 shadow-sm"><div class="card-body">
                <div class="d-flex justify-content-between gap-3"><h2 class="h5">{{ $note->title }} @if($note->is_pinned)<span class="badge text-bg-warning">Pinned</span>@endif</h2>
                <form method="POST" action="{{ route('study-notes.destroy', $note) }}" onsubmit="return confirm('Delete this note?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></div>
                <p class="mb-2" style="white-space:pre-wrap">{{ $note->body }}</p>
                <form method="POST" action="{{ route('study-notes.update', $note) }}">@csrf @method('PUT')
                    <input type="hidden" name="title" value="{{ $note->title }}"><input type="hidden" name="body" value="{{ $note->body }}">
                    <input type="hidden" name="is_pinned" value="{{ $note->is_pinned ? 0 : 1 }}">
                    <button class="btn btn-sm btn-outline-secondary">{{ $note->is_pinned ? 'Unpin' : 'Pin note' }}</button>
                </form>
            </div></div></div>
        @empty <div class="col-12"><div class="alert alert-light border">You have not saved any notes yet.</div></div> @endforelse
    </div>
    <div class="mt-3">{{ $notes->links() }}</div>
</div>
@endsection
