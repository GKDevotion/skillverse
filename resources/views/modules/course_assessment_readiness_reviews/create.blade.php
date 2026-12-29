@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Create record: Course Assessment Readiness Reviews</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('sv.p520.store') }}">
                @csrf
                
                @include('modules.course_assessment_readiness_reviews._form')
            </form>
        </div>
    </div>
</div>
@endsection
