@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Create record: Learner Progress Milestone Reviews</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('sv.p522.store') }}">
                @csrf
                
                @include('modules.learner_progress_milestone_reviews._form')
            </form>
        </div>
    </div>
</div>
@endsection
