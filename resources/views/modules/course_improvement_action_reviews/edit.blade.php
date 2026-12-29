@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Edit record: Course Improvement Action Reviews</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('sv.p530.update', $record) }}">
                @csrf
                @method("PUT")
                @include('modules.course_improvement_action_reviews._form')
            </form>
        </div>
    </div>
</div>
@endsection
