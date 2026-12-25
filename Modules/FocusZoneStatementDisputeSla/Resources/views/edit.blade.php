@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">SLA Targets · {{ $case->case_number }}</h1>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('focus-zone-statement-disputes.sla.update',$case) }}" class="card card-body">@csrf @method('PUT')
<label class="form-label">SLA priority</label><select name="sla_priority" class="form-select mb-3">@foreach(['standard','high','critical'] as $v)<option value="{{ $v }}" @selected(($case->sla_priority??'standard')===$v)>{{ ucfirst($v) }}</option>@endforeach</select>
<label class="form-label">Response due</label><input type="datetime-local" name="response_due_at" class="form-control mb-3" value="{{ $case->response_due_at?->format('Y-m-d\TH:i') }}">
<label class="form-label">Resolution due</label><input type="datetime-local" name="resolution_due_at" class="form-control mb-3" value="{{ $case->resolution_due_at?->format('Y-m-d\TH:i') }}">
<button class="btn btn-primary">Save SLA targets</button></form></div>
@endsection
