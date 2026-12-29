@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Create record: Learner Participation Follow-up Records</h3><div class="card"><div class="card-body"><form method="POST" action="{{ route('sv.p509.store') }}">@csrf 
@include('modules.learner_participation_follow_up_records._form')
</form></div></div></div>
@endsection
