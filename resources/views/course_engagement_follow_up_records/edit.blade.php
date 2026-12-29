@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Edit record: Course Engagement Follow-up Records</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p476.update', $record) }}">@csrf @method("PUT")
@include('skillverse.course_engagement_follow_up_records._form')
</form></div></div></div>
@endsection
