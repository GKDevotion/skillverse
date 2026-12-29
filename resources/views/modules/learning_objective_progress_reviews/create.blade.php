@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Create record: Learning Objective Progress Reviews</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('sv.p524.store') }}">
                @csrf
                
                @include('modules.learning_objective_progress_reviews._form')
            </form>
        </div>
    </div>
</div>
@endsection
