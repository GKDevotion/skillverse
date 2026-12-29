@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Create record: Learning Activity Outcome Reviews</h3><div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p514.store') }}">@csrf 
@include('modules.learning_activity_outcome_reviews._form')
</form></div></div></div>
@endsection
