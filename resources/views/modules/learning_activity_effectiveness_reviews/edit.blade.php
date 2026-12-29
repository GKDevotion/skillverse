@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Edit record: Learning Activity Effectiveness Reviews</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('sv.p531.update', $record) }}">
                @csrf
                @method("PUT")
                @include('modules.learning_activity_effectiveness_reviews._form')
            </form>
        </div>
    </div>
</div>
@endsection
