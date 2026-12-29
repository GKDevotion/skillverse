@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Edit record: Learning Session Quality Checks</h3><div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p511.update',$record) }}">@csrf @method("PUT")
@include('modules.learning_session_quality_checks._form')
</form></div></div></div>
@endsection
