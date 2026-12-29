@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Edit record: Course Learning Outcome Assessments</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('sv.p527.update', $record) }}">
                @csrf
                @method("PUT")
                @include('modules.course_learning_outcome_assessments._form')
            </form>
        </div>
    </div>
</div>
@endsection
