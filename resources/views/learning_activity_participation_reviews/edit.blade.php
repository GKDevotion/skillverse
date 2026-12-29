@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h3 class="mb-3">Edit record: Learning Activity Participation Reviews</h3>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('sv.p491.update', $record) }}">
            @csrf @method("PUT")
            @include('skillverse.learning_activity_participation_reviews._form')
        </form>
    </div></div>
</div>
@endsection
