@extends('layouts.app')
@section('content')
<div class="container py-4"><div class="card"><div class="card-header d-flex justify-content-between"><h4 class="mb-0">Learner Collaborative Learning Contribution Assessments</h4><a href="{{ route('sv.p739.edit', $record) }}" class="btn btn-sm btn-primary">Edit</a></div>
<div class="card-body">
<dl class="row">
<dt class="col-sm-3">Title</dt><dd class="col-sm-9">{{ $record->title }}</dd>
<dt class="col-sm-3">Reference</dt><dd class="col-sm-9">{{ $record->reference_code ?: '—' }}</dd>
<dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ str_replace('_', ' ', ucfirst($record->status)) }}</dd>
<dt class="col-sm-3">Review date</dt><dd class="col-sm-9">{{ optional($record->review_date)->format('d M Y') ?: '—' }}</dd>
<dt class="col-sm-3">Notes</dt><dd class="col-sm-9">{{ $record->notes ?: '—' }}</dd>
</dl><a href="{{ route('sv.p739.index') }}" class="btn btn-light">Back</a>
</div></div></div>
@endsection
