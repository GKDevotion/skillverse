@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Record Governance Exception</h1>
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('focus-zone-retention-governance-exceptions.store') }}" class="card card-body">
        @csrf
        <div class="mb-3"><label class="form-label">Title</label><input name="title" class="form-control" required maxlength="180" value="{{ old('title') }}"></div>
        <div class="mb-3"><label class="form-label">Reference code</label><input name="reference_code" class="form-control" maxlength="40" value="{{ old('reference_code') }}"></div>
        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
        <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Severity</label><select name="severity" class="form-select">@foreach(['low','medium','high','critical'] as $v)<option value="{{ $v }}" @selected(old('severity','medium')===$v)>{{ ucfirst($v) }}</option>@endforeach</select></div>
        <div class="col-md-6 mb-3"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['open','under_review','mitigated','closed'] as $v)<option value="{{ $v }}" @selected(old('status','open')===$v)>{{ str_replace('_',' ',ucfirst($v)) }}</option>@endforeach</select></div></div>
        <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Identified on</label><input type="date" name="identified_on" class="form-control" value="{{ old('identified_on') }}"></div><div class="col-md-6 mb-3"><label class="form-label">Target resolution</label><input type="date" name="target_resolution_date" class="form-control" value="{{ old('target_resolution_date') }}"></div></div>
        <div><button class="btn btn-primary">Save exception</button> <a class="btn btn-outline-secondary" href="{{ route('focus-zone-retention-governance-exceptions.index') }}">Cancel</a></div>
    </form>
</div>
@endsection
