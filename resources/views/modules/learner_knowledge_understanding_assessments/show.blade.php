@extends('layouts.app')
@section('content')
<div class="container py-4"><div class="d-flex justify-content-between"><h1 class="h3">Learner Knowledge Understanding Assessments</h1><a class="btn btn-outline-primary" href="{{ route('sv.p621.edit',$record) }}">Edit</a></div>
<div class="card border-0 shadow-sm"><div class="card-body"><h2 class="h5">{{ $record->title }}</h2><p><strong>Reference:</strong> {{ $record->reference ?: '—' }}</p><p><strong>Status:</strong> {{ str_replace('_',' ',ucfirst($record->status)) }}</p><p><strong>Due date:</strong> {{ optional($record->due_date)->format('d M Y') ?: '—' }}</p><p><strong>Notes:</strong> {{ $record->notes ?: '—' }}</p></div></div>
<a class="btn btn-link px-0 mt-3" href="{{ route('sv.p621.index') }}">Back to list</a></div>
@endsection
