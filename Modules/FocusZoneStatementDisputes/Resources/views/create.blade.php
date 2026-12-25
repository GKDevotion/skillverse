@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">Open Statement Dispute</h1>@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('focus-zone-statement-disputes.store') }}" class="card card-body">@csrf
<label class="form-label">Statement entry</label><select name="statement_line_id" class="form-select mb-3" required><option value="">Choose entry</option>@foreach($lines as $line)<option value="{{ $line->id }}">#{{ $line->id }} · {{ $line->supplier_name }} · {{ $line->currency }} {{ number_format(max((float)$line->debit_amount,(float)$line->credit_amount),2) }}</option>@endforeach</select>
<label class="form-label">Reason</label><select name="reason" class="form-select mb-3" required>@foreach(['incorrect_amount','duplicate_entry','missing_payment','wrong_supplier','incorrect_date','other'] as $reason)<option value="{{ $reason }}">{{ ucfirst(str_replace('_',' ',$reason)) }}</option>@endforeach</select>
<label class="form-label">Description</label><textarea name="description" class="form-control mb-3" rows="4" maxlength="5000" required></textarea>
<label class="form-label">Priority</label><select name="priority" class="form-select mb-3"><option value="normal">Normal</option><option value="low">Low</option><option value="high">High</option></select>
<label class="form-label">Target resolution date (optional)</label><input type="date" name="target_resolution_on" class="form-control mb-3"><button class="btn btn-primary">Create case</button></form></div>
@endsection
