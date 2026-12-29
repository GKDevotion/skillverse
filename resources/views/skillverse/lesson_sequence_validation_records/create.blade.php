@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 850px;">
    <h1 class="h3 mb-1">Add Lesson Sequence Validation Records</h1>
    <p class="text-muted mb-3">Enter the details below.</p>
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        <form method="POST" action="{{ route('lesson_sequence_validation_records.store') }}">
            @csrf
            @include('skillverse.lesson_sequence_validation_records._form')
            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">Save record</button>
                <a class="btn btn-outline-secondary" href="{{ route('lesson_sequence_validation_records.index') }}">Cancel</a>
            </div>
        </form>
    </div></div>
</div>
@endsection
