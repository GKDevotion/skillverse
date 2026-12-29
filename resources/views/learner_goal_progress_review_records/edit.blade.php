@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Edit record: Learner Goal Progress Review Records</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p483.update', $record) }}">@csrf @method("PUT")
@include('skillverse.learner_goal_progress_review_records._form')
</form></div></div></div>
@endsection
