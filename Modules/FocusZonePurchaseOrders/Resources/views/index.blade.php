@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Purchase Orders</h2><p class="text-muted">Create a draft purchase order from a selected supplier quote. No supplier is contacted automatically.</p>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>@endif
@if($quotes->isNotEmpty())<div class="card card-body mb-4"><h5>Create draft order</h5><form method="POST" action="{{route('focus-zone-purchase-orders.store')}}" class="row g-2">@csrf
<div class="col-md-5"><select class="form-select" name="quote_id" required><option value="">Select approved quote</option>@foreach($quotes as $q)<option value="{{$q->id}}">{{$q->quoted_item_name}} — {{$suppliers[$q->supplier_id]??'Supplier'}} — {{$q->currency}} {{$q->unit_price}} / unit</option>@endforeach</select></div>
<div class="col-md-2"><input class="form-control" type="number" name="quantity" min="1" value="1" required placeholder="Quantity"></div>
<div class="col-md-2"><input class="form-control" type="date" name="expected_on" min="{{date('Y-m-d')}}" placeholder="Expected date"></div>
<div class="col-md-3"><input class="form-control" name="terms" placeholder="Order terms (optional)"></div>
<div class="col-12"><button class="btn btn-primary">Create draft purchase order</button></div></form></div>@else<div class="alert alert-info">No selected quotes are available for a new purchase order.</div>@endif
<div class="table-responsive"><table class="table"><thead><tr><th>Order number</th><th>Item</th><th>Quantity</th><th>Total</th><th>Date</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($orders as $o)<tr><td>{{$o->order_number}}</td><td>{{$o->item_name}}</td><td>{{$o->quantity}} {{$o->unit}}</td><td>{{$o->currency}} {{$o->line_total}}</td><td>{{$o->ordered_on?->format('d M Y')}}</td><td>{{$o->status}}</td><td><a class="btn btn-sm btn-outline-primary" href="{{route('focus-zone-purchase-orders.show',$o)}}">View</a></td></tr>@empty<tr><td colspan="7">No purchase orders yet.</td></tr>@endforelse</tbody></table></div>{{ $orders->links() }}</div>
@endsection
