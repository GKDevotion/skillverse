@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Create record: Learner Skill Development Plans</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('sv.p516.store') }}">
                @csrf
                
                @include('modules.learner_skill_development_plans._form')
            </form>
        </div>
    </div>
</div>
@endsection
