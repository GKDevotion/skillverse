@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Edit record: Course Discussion Moderation Reviews</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p482.update', $record) }}">@csrf @method("PUT")
@include('skillverse.course_discussion_moderation_reviews._form')
</form></div></div></div>
@endsection
