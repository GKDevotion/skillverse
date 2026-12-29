@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Edit record: Learning Path Progress Review Records</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p478.update', $record) }}">@csrf @method("PUT")
@include('skillverse.learning_path_progress_review_records._form')
</form></div></div></div>
@endsection
