@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Edit record: Learning Resource Quality Checks</h3>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('sv.p528.update', $record) }}">
                @csrf
                @method("PUT")
                @include('modules.learning_resource_quality_checks._form')
            </form>
        </div>
    </div>
</div>
@endsection
