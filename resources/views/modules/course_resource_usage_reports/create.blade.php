@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Create record: Course Resource Usage Reports</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('sv.p523.store') }}">
                @csrf
                
                @include('modules.course_resource_usage_reports._form')
            </form>
        </div>
    </div>
</div>
@endsection
