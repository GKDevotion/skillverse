@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h4 mb-1">Offline Payment Register</h1>
    <p class="text-muted mb-3">{{ $order->order_number ?? ('Order #'.$order->id) }}</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone-po-payments.store', $order) }}">@csrf
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label">Amount</label><input type="number" min="0.01" step="0.01" name="amount" class="form-control" required></div>
                <div class="col-md-2"><label class="form-label">Currency</label><input name="currency" class="form-control" maxlength="3" value="INR" required></div>
                <div class="col-md-2"><label class="form-label">Method</label><select name="payment_method" class="form-select"><option value="bank_transfer">Bank transfer</option><option value="cash">Cash</option><option value="card">Card</option><option value="cheque">Cheque</option><option value="other">Other</option></select></div>
                <div class="col-md-2"><label class="form-label">Paid on</label><input type="date" name="paid_on" class="form-control" value="{{ now()->toDateString() }}" required></div>
                <div class="col-md-4"><label class="form-label">Reference</label><input name="reference_number" class="form-control" maxlength="120"></div>
                <div class="col-12"><label class="form-label">Note</label><input name="note" class="form-control" maxlength="2000"></div>
                <div class="col-12"><button class="btn btn-primary">Add payment record</button></div>
            </div>
        </form>
        <small class="text-muted d-block mt-2">Records payments made outside SkillVerse. No payment gateway or bank verification is connected.</small>
    </div></div>
    <div class="card"><div class="table-responsive"><table class="table table-striped mb-0">
        <thead><tr><th>Date</th><th>Amount</th><th>Method</th><th>Reference</th><th>Note</th><th></th></tr></thead><tbody>
        @forelse($payments as $payment)
        <tr><td>{{ $payment->paid_on?->format('d M Y') }}</td><td>{{ $payment->currency }} {{ number_format((float)$payment->amount, 2) }}</td><td>{{ str_replace('_',' ',ucfirst($payment->payment_method)) }}</td><td>{{ $payment->reference_number ?: '—' }}</td><td>{{ $payment->note ?: '—' }}</td><td><form method="POST" action="{{ route('focus-zone-po-payments.destroy', $payment) }}" onsubmit="return confirm('Delete this payment record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">No payments recorded.</td></tr>@endforelse
        </tbody></table></div></div>
</div>
@endsection
