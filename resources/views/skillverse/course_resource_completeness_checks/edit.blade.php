@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 850px;">
    <h1 class="h3 mb-1">Edit Course Resource Completeness Checks</h1>
    <p class="text-muted mb-3">Update the record details below.</p>
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        <form method="POST" action="{{ route('course_resource_completeness_checks.update', $record) }}">
            @csrf
            @method('PUT')
            @include('skillverse.course_resource_completeness_checks._form')
            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">Update record</button>
                <a class="btn btn-outline-secondary" href="{{ route('course_resource_completeness_checks.index') }}">Cancel</a>
            </div>
        </form>
    </div></div>
</div>
@endsection
