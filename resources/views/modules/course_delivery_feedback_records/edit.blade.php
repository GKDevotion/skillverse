@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Edit record: Course Delivery Feedback Records</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('sv.p517.update', $record) }}">
                @csrf
                @method("PUT")
                @include('modules.course_delivery_feedback_records._form')
            </form>
        </div>
    </div>
</div>
@endsection
