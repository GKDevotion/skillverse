@extends('layouts.app')
@section('content')
<div class="container py-4"><div class="d-flex justify-content-between flex-wrap gap-2"><div><h2>Purchase Order {{$order->order_number}}</h2><div class="text-muted">Status: {{ucfirst($order->status)}}</div></div><a class="btn btn-outline-secondary" href="{{route('focus-zone-purchase-orders.index')}}">Back to orders</a></div>
@if(session('success'))<div class="alert alert-success mt-3">{{session('success')}}</div>@endif
<div class="card card-body mt-3"><div class="row"><div class="col-md-6"><h5>Supplier</h5><p>{{$supplier->supplier_name??'Supplier record unavailable'}}<br>{{$supplier->email??''}}<br>{{$supplier->phone??''}}</p></div>
<div class="col-md-6"><h5>Order details</h5><p>Order date: {{$order->ordered_on?->format('d M Y')}}<br>Expected date: {{$order->expected_on?->format('d M Y')??'Not specified'}}<br>Quote reference: #{{$order->quote_id}}</p></div></div>
<div class="table-responsive"><table class="table"><thead><tr><th>Description</th><th>Quantity</th><th>Unit price</th><th>Total</th></tr></thead><tbody><tr><td>{{$order->item_name}}</td><td>{{$order->quantity}} {{$order->unit}}</td><td>{{$order->currency}} {{$order->unit_price}}</td><td>{{$order->currency}} {{$order->line_total}}</td></tr></tbody></table></div>
@if($order->terms)<h6>Terms / notes</h6><p>{{$order->terms}}</p>@endif
<div class="d-flex gap-2 flex-wrap"><a class="btn btn-primary" href="{{route('focus-zone-purchase-orders.print',$order)}}">Print order</a>
@if(in_array($order->status,['draft','sent','acknowledged']))<form method="POST" action="{{route('focus-zone-purchase-orders.status',$order)}}" class="d-flex gap-2">@csrf @method('PATCH')
<select class="form-select" name="status">@if($order->status==='draft')<option value="sent">Mark sent</option><option value="cancelled">Cancel</option>@elseif($order->status==='sent')<option value="acknowledged">Mark acknowledged</option><option value="cancelled">Cancel</option>@else<option value="cancelled">Cancel</option>@endif</select><button class="btn btn-outline-primary">Update status</button></form>@endif</div>
</div></div>
@endsection
