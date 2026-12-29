@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Edit record: Learner Course Readiness Reviews</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('sv.p526.update', $record) }}">
                @csrf
                @method("PUT")
                @include('modules.learner_course_readiness_reviews._form')
            </form>
        </div>
    </div>
</div>
@endsection
