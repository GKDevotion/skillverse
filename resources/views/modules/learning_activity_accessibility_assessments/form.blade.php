@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h3 mb-3">{{ $record->exists ? 'Edit' : 'Create' }} Learning Activity Accessibility Assessments</h1>
<form method="POST" action="{{ $record->exists ? route('sv.p632.update',$record) : route('sv.p632.store') }}" class="card card-body border-0 shadow-sm">
@csrf @if($record->exists) @method('PUT') @endif
<div class="mb-3"><label class="form-label" for="title">Title</label><input id="title" name="title" class="form-control" maxlength="180" required value="{{ old('title',$record->title) }}">@error('title')<div class="text-danger small">{{ $message }}</div>@enderror</div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label" for="reference">Reference</label><input id="reference" name="reference" class="form-control" maxlength="100" value="{{ old('reference',$record->reference) }}"></div>
<div class="col-md-6 mb-3"><label class="form-label" for="status">Status</label><select id="status" name="status" class="form-select">@foreach(['pending'=>'Pending','in_progress'=>'In progress','completed'=>'Completed','on_hold'=>'On hold'] as $v=>$label)<option value="{{ $v }}" @selected(old('status',$record->status ?: 'pending')===$v)>{{ $label }}</option>@endforeach</select></div></div>
<div class="mb-3"><label class="form-label" for="due_date">Due date</label><input type="date" id="due_date" name="due_date" class="form-control" value="{{ old('due_date',optional($record->due_date)->format('Y-m-d')) }}"></div>
<div class="mb-3"><label class="form-label" for="notes">Notes</label><textarea id="notes" name="notes" rows="4" class="form-control">{{ old('notes',$record->notes) }}</textarea></div>
<button class="btn btn-primary">Save record</button> <a class="btn btn-outline-secondary" href="{{ route('sv.p632.index') }}">Cancel</a>
</form></div>
@endsection
