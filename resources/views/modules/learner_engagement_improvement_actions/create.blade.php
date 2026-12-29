@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Create record: Learner Engagement Improvement Actions</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('sv.p519.store') }}">
                @csrf
                
                @include('modules.learner_engagement_improvement_actions._form')
            </form>
        </div>
    </div>
</div>
@endsection
