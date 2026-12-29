@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Edit record: Course Activity Improvement Reviews</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p500.update', $record) }}">@csrf @method("PUT")
@include('skillverse.course_activity_improvement_reviews._form')
</form></div></div></div>
@endsection
