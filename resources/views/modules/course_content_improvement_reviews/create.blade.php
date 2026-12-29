@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Create record: Course Content Improvement Reviews</h3><div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p513.store') }}">@csrf 
@include('modules.course_content_improvement_reviews._form')
</form></div></div></div>
@endsection
