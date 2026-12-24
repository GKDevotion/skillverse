@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3">Survey Management</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <form method="POST" action="{{ route('admin.surveys.store') }}">@csrf
            <input class="form-control mb-2" name="title" placeholder="Survey title" required>
            <textarea class="form-control mb-2" name="description" placeholder="Description"></textarea>
            <label class="form-label">Questions JSON</label>
            <textarea class="form-control font-monospace mb-2" name="questions_json" rows="5" required placeholder='[{"key":"rating","label":"How was your experience?","type":"choice","options":["Good","Average","Poor"]}]'></textarea>
            <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="active"><label class="form-check-label" for="active">Publish immediately</label></div>
            <button class="btn btn-primary">Create survey</button>
        </form>
    </div></div>
    <div class="card border-0 shadow-sm"><div class="list-group list-group-flush">
        @foreach($surveys as $survey)
            <div class="list-group-item d-flex justify-content-between align-items-center"><div><strong>{{ $survey->title }}</strong><div class="small text-muted">{{ $survey->responses_count }} responses · {{ $survey->is_active ? 'Active' : 'Inactive' }}</div></div>
            <form method="POST" action="{{ route('admin.surveys.toggle', $survey) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">{{ $survey->is_active ? 'Deactivate' : 'Activate' }}</button></form></div>
        @endforeach
    </div></div>{{ $surveys->links() }}
</div>
@endsection
