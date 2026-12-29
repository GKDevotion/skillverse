@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Edit record: Course Delivery Quality Reviews</h3><div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p507.update',$record) }}">@csrf @method("PUT")
@include('modules.course_delivery_quality_reviews._form')
</form></div></div></div>
@endsection
