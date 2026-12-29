@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Edit record: Course Accessibility Improvement Requests</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p497.update', $record) }}">@csrf @method("PUT")
@include('skillverse.course_accessibility_improvement_requests._form')
</form></div></div></div>
@endsection
