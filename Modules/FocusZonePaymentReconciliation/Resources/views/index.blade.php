@extends('layouts.app')
@section('content')
<div class="container py-4">
<h1 class="h4">Payment Reconciliation Register</h1>
<p class="text-muted">Compare your manually recorded payments with your own supplier/bank statement.</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card"><div class="table-responsive"><table class="table table-striped mb-0">
<thead><tr><th>Paid on</th><th>Amount</th><th>Method / reference</th><th>Reconciliation</th><th>Statement reference</th><th>Save</th></tr></thead><tbody>
@forelse($payments as $payment)
@php($record=$records->get($payment->id))
<tr><form method="POST" action="{{ route('focus-zone-payment-reconciliation.store',$payment) }}">@csrf
<td>{{ $payment->paid_on?->format('d M Y') }}</td>
<td>{{ $payment->currency }} {{ number_format((float)$payment->amount,2) }}</td>
<td>{{ str_replace('_',' ',$payment->payment_method) }}<br><small>{{ $payment->reference_number ?: '—' }}</small></td>
<td><select name="reconciliation_status" class="form-select form-select-sm"><option value="pending" @selected(($record->reconciliation_status ?? 'pending')==='pending')>Pending</option><option value="matched" @selected(($record->reconciliation_status ?? '')==='matched')>Matched</option><option value="needs_review" @selected(($record->reconciliation_status ?? '')==='needs_review')>Needs review</option><option value="not_in_statement" @selected(($record->reconciliation_status ?? '')==='not_in_statement')>Not in statement</option></select></td>
<td><input name="statement_reference" class="form-control form-control-sm" maxlength="120" value="{{ $record->statement_reference ?? '' }}" placeholder="Statement ref"><input type="date" name="statement_date" class="form-control form-control-sm mt-1" value="{{ $record?->statement_date?->format('Y-m-d') }}"></td>
<td><input name="note" class="form-control form-control-sm mb-1" maxlength="2000" value="{{ $record->note ?? '' }}" placeholder="Note"><button class="btn btn-sm btn-primary">Save</button></td>
</form></tr>
@empty<tr><td colspan="6" class="text-center text-muted py-4">No payment records found.</td></tr>@endforelse
</tbody></table></div><div class="card-body">{{ $payments->links() }}</div></div>
</div>
@endsection
