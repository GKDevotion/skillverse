@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h3 class="mb-3">Edit record: Course Discussion Follow-up Records</h3>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('sv.p492.update', $record) }}">
            @csrf @method("PUT")
            @include('skillverse.course_discussion_follow_up_records._form')
        </form>
    </div></div>
</div>
@endsection
