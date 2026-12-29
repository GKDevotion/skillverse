@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h3">Learning Resource Usefulness Evaluations</h1><div class="card"><div class="card-body"><h2 class="h5">{{ $record->title }}</h2><p>Reference: {{ $record->reference ?: '—' }}</p><p>Status: {{ str_replace('_',' ',$record->status) }}</p><p>Due date: {{ optional($record->due_date)->format('d M Y') ?: '—' }}</p><p>Notes: {{ $record->notes ?: '—' }}</p><a href="{{ route('sv.p551.index') }}">Back</a></div></div></div>
@endsection
