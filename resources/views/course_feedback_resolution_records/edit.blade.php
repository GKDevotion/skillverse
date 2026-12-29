@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h3 class="mb-3">Edit record: Course Feedback Resolution Records</h3>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('sv.p495.update', $record) }}">
            @csrf @method("PUT")
            @include('skillverse.course_feedback_resolution_records._form')
        </form>
    </div></div>
</div>
@endsection
