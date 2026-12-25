@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">Resolve {{ $case->case_number }}</h1>@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('focus-zone-statement-disputes.resolution.store',$case) }}" class="card card-body">@csrf
<label class="form-label">Outcome</label><select name="outcome" class="form-select mb-3" required>@foreach(['corrected','credit_issued','payment_confirmed','statement_reissued','no_change','other'] as $v)<option value="{{ $v }}">{{ ucfirst(str_replace('_',' ',$v)) }}</option>@endforeach</select>
<label class="form-label">Resolution details</label><textarea name="resolution_note" class="form-control mb-3" rows="5" maxlength="5000" required></textarea>
<label class="form-label">Resolved on</label><input type="date" name="resolved_on" value="{{ now()->toDateString() }}" class="form-control mb-3" required><button class="btn btn-primary">Record resolution</button></form></div>
@endsection
