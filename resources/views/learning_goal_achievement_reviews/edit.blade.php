@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Edit record: Learning Goal Achievement Reviews</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p504.update', $record) }}">@csrf @method("PUT")
@include('skillverse.learning_goal_achievement_reviews._form')
</form></div></div></div>
@endsection
