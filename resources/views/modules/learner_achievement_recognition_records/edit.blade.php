@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Edit record: Learner Achievement Recognition Records</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('sv.p535.update', $record) }}">
                @csrf
                @method("PUT")
                @include('modules.learner_achievement_recognition_records._form')
            </form>
        </div>
    </div>
</div>
@endsection
