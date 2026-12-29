@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Create record: Learning Resource Accessibility Checks</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p501.store') }}">@csrf 
@include('skillverse.learning_resource_accessibility_checks._form')
</form></div></div></div>
@endsection
