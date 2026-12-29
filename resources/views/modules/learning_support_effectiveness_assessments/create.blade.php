@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h3 mb-3">Learning Support Effectiveness Assessments</h1><div class="card"><div class="card-body"><form method="POST" action="{{ isset($record) ? route('sv.p564.update',$record) : route('sv.p564.store') }}">@csrf @if(isset($record)) @method('PUT') @endif
<div class="mb-3"><label class="form-label">Title *</label><input name="title" required maxlength="180" class="form-control" value="{{ old('title',$record->title ?? '') }}">@error('title')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Reference</label><input name="reference" maxlength="100" class="form-control" value="{{ old('reference',$record->reference ?? '') }}"></div>
<div class="col-md-6 mb-3"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['draft'=>'Draft','in_progress'=>'In progress','completed'=>'Completed','on_hold'=>'On hold'] as $value=>$label)<option value="{{ $value }}" @selected(old('status',$record->status ?? 'draft')===$value)>{{ $label }}</option>@endforeach</select></div>
<div class="col-md-6 mb-3"><label class="form-label">Due date</label><input type="date" name="due_date" class="form-control" value="{{ old('due_date',isset($record) && $record->due_date ? $record->due_date->format('Y-m-d') : '') }}"></div></div>
<div class="mb-3"><label class="form-label">Notes</label><textarea name="notes" rows="4" maxlength="5000" class="form-control">{{ old('notes',$record->notes ?? '') }}</textarea></div>
<button class="btn btn-primary">Save record</button> <a class="btn btn-light" href="{{ route('sv.p564.index') }}">Cancel</a></form></div></div></div>
@endsection
