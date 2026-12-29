@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h3 class="mb-3">Edit record: Study Schedule Adjustment Requests</h3>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('sv.p487.update', $record) }}">
            @csrf @method("PUT")
            @include('skillverse.study_schedule_adjustment_requests._form')
        </form>
    </div></div>
</div>
@endsection
