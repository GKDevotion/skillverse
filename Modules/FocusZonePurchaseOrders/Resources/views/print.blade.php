<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Purchase Order {{$order->order_number}}</title><style>
body{font:14px Arial,sans-serif;color:#222;margin:32px}h1{font-size:24px;margin-bottom:4px}.muted{color:#666}.row{display:flex;justify-content:space-between;gap:24px;margin:28px 0}.panel{flex:1}table{width:100%;border-collapse:collapse;margin-top:24px}th,td{padding:12px;border:1px solid #ddd;text-align:left}th{background:#f5f5f5}.total{text-align:right;font-size:18px;font-weight:bold;margin-top:18px}.actions{margin:24px 0}@media print{.actions{display:none}body{margin:12mm}}
</style></head><body><div class="actions"><button onclick="window.print()">Print / Save PDF</button></div>
<h1>PURCHASE ORDER</h1><div class="muted">SkillVerse · {{$order->order_number}}</div>
<div class="row"><div class="panel"><strong>Supplier</strong><p>{{$supplier->supplier_name??'Supplier'}}<br>{{$supplier->contact_name??''}}<br>{{$supplier->email??''}}<br>{{$supplier->phone??''}}</p></div>
<div class="panel"><strong>Order information</strong><p>Order number: {{$order->order_number}}<br>Order date: {{$order->ordered_on?->format('d M Y')}}<br>Expected date: {{$order->expected_on?->format('d M Y')??'—'}}<br>Status: {{strtoupper($order->status)}}</p></div></div>
<table><thead><tr><th>Description</th><th>Qty</th><th>Unit</th><th>Unit price</th><th>Line total</th></tr></thead><tbody><tr><td>{{$order->item_name}}</td><td>{{$order->quantity}}</td><td>{{$order->unit}}</td><td>{{$order->currency}} {{$order->unit_price}}</td><td>{{$order->currency}} {{$order->line_total}}</td></tr></tbody></table>
<div class="total">Total: {{$order->currency}} {{$order->line_total}}</div>
@if($order->terms)<p><strong>Terms / notes:</strong><br>{{ $order->terms }}</p>@endif
<p class="muted">This document is a draft purchasing record unless separately approved and sent by you. It is not proof of supplier acceptance or payment.</p>
</body></html>
