@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Edit record: Learner Engagement Survey Records</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('sv.p529.update', $record) }}">
                @csrf
                @method("PUT")
                @include('modules.learner_engagement_survey_records._form')
            </form>
        </div>
    </div>
</div>
@endsection
