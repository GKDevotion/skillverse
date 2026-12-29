@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Edit record: Learner Study Reflection Records</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p502.update', $record) }}">@csrf @method("PUT")
@include('skillverse.learner_study_reflection_records._form')
</form></div></div></div>
@endsection
