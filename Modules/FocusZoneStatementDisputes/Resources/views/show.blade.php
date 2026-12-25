@extends('layouts.app')
@section('content')
<div class="container py-4"><a href="{{ route('focus-zone-statement-disputes.index') }}">← Disputes</a><h1 class="h4 mt-3">{{ $case->case_number }}</h1><p class="text-muted">Statement row #{{ $line->id }} · {{ $line->supplier_name }} · {{ $line->currency }}</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<form method="POST" action="{{ route('focus-zone-statement-disputes.update',$case) }}" class="card card-body">@csrf @method('PUT')
<label class="form-label">Description</label><textarea name="description" class="form-control mb-3" rows="4" required>{{ old('description',$case->description) }}</textarea>
<label class="form-label">Priority</label><select name="priority" class="form-select mb-3">@foreach(['low','normal','high'] as $v)<option value="{{ $v }}" @selected($case->priority===$v)>{{ ucfirst($v) }}</option>@endforeach</select>
<label class="form-label">Target resolution date</label><input type="date" name="target_resolution_on" class="form-control mb-3" value="{{ $case->target_resolution_on?->format('Y-m-d') }}"><button class="btn btn-primary">Save case details</button></form>
<div class="card card-body mt-3"><div><strong>Status:</strong> {{ ucfirst(str_replace('_',' ',$case->status)) }}</div><div><strong>Reason:</strong> {{ ucfirst(str_replace('_',' ',$case->reason)) }}</div><div><strong>Opened:</strong> {{ $case->created_at?->format('d M Y H:i') }}</div></div></div>
@endsection
