@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Edit record: Learner Study Plan Review Records</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p477.update', $record) }}">@csrf @method("PUT")
@include('skillverse.learner_study_plan_review_records._form')
</form></div></div></div>
@endsection
