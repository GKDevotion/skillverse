@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 850px;">
    <div class="mb-3">
        <h1 class="h3 mb-1">Edit Content Publishing Release Checks</h1>
        <p class="text-muted mb-0">Enter the details below.</p>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('content_publishing_release_checks.update', $record) }}">
                @csrf
                @method('PUT')
                @include('skillverse.content_publishing_release_checks._form')
                <div class="d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Save record</button>
                    <a class="btn btn-outline-secondary" href="{{ route('content_publishing_release_checks.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
