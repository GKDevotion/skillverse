@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Create record: Learner Learning Experience Surveys</h3><div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p515.store') }}">@csrf 
@include('modules.learner_learning_experience_surveys._form')
</form></div></div></div>
@endsection
