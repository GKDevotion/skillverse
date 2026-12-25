@extends('layouts.app')
@section('content')
<div class="container py-4">
<div class="d-flex justify-content-between align-items-center mb-3">
<h1 class="h4 mb-0">Payment Record Receipt</h1>
<button class="btn btn-outline-primary" onclick="window.print()">Print</button>
</div>
<div class="card" id="payment-receipt"><div class="card-body p-4">
<div class="d-flex justify-content-between border-bottom pb-3 mb-3"><div><h2 class="h5 mb-1">Payment record</h2><div class="text-muted">SkillVerse · Purchase management</div></div><div class="text-end"><strong>Record #{{ $payment->id }}</strong><br>{{ $payment->paid_on?->format('d M Y') }}</div></div>
<dl class="row mb-0">
<dt class="col-sm-4">Purchase order</dt><dd class="col-sm-8">{{ $order->order_number ?? ('Order #'.$order->id) }}</dd>
<dt class="col-sm-4">Amount recorded</dt><dd class="col-sm-8">{{ $payment->currency }} {{ number_format((float)$payment->amount,2) }}</dd>
<dt class="col-sm-4">Payment method</dt><dd class="col-sm-8">{{ str_replace('_',' ',ucfirst($payment->payment_method)) }}</dd>
<dt class="col-sm-4">Reference</dt><dd class="col-sm-8">{{ $payment->reference_number ?: '—' }}</dd>
<dt class="col-sm-4">Note</dt><dd class="col-sm-8">{{ $payment->note ?: '—' }}</dd>
</dl>
<div class="alert alert-warning mt-4 mb-0">This document confirms that a payment was manually recorded in SkillVerse. It is not a bank-issued receipt or proof of cleared funds.</div>
</div></div>
</div>
<style>@media print{nav,.navbar,.btn,footer{display:none!important}body{background:#fff!important}.container{max-width:100%!important}.card{border:0!important;box-shadow:none!important}}</style>
@endsection
