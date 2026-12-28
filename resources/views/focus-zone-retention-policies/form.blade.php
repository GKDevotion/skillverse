@extends('layouts.app')
@section('content')
<div class="container py-4"><h3>{{ $policy->exists?'Edit':'Create' }} Retention Policy</h3>
<form method="POST" action="{{ $policy->exists?route('focus-zone.dispute-retention-policies.update',$policy):route('focus-zone.dispute-retention-policies.store') }}">@csrf @if($policy->exists)@method('PUT')@endif
<div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" maxlength="120" required value="{{ old('name',$policy->name) }}"></div>
<div class="mb-3"><label class="form-label">Category</label><input class="form-control" name="category" maxlength="50" required value="{{ old('category',$policy->category?:'general') }}"></div>
<div class="row"><div class="col-md-6 mb-3"><label>Retention days</label><input class="form-control" type="number" min="1" max="36500" name="retention_days" required value="{{ old('retention_days',$policy->retention_days) }}"></div>
<div class="col-md-6 mb-3"><label>Review interval days</label><input class="form-control" type="number" min="1" max="36500" name="review_interval_days" required value="{{ old('review_interval_days',$policy->review_interval_days?:90) }}"></div></div>
<div class="mb-3"><label>Notes</label><textarea class="form-control" name="notes">{{ old('notes',$policy->notes) }}</textarea></div>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<button class="btn btn-primary">Save</button><a class="btn btn-light" href="{{ route('focus-zone.dispute-retention-policies.index') }}">Cancel</a></form></div>
@endsection
