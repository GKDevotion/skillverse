@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Edit record: Learning Content Update Suggestions</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p498.update', $record) }}">@csrf @method("PUT")
@include('skillverse.learning_content_update_suggestions._form')
</form></div></div></div>
@endsection
