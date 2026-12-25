@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Order Notes</h2><p>{{$order->order_number}} · {{$order->item_name}}</p><a class="btn btn-outline-secondary mb-3" href="{{route('focus-zone-purchase-orders.show',$order)}}">Back to order</a>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{$errors->first()}}</div>@endif
<form method="POST" action="{{route('focus-zone-purchase-order-notes.store',$order)}}" class="card card-body mb-4">@csrf
<div class="row g-2"><div class="col-md-3"><select name="note_type" class="form-select"><option value="general">General</option><option value="call">Phone call</option><option value="email">Email</option><option value="delivery">Delivery</option><option value="issue">Issue</option></select></div><div class="col-md-3"><input name="noted_at" type="datetime-local" class="form-control"></div><div class="col-12"><textarea name="note" class="form-control" rows="3" maxlength="5000" required placeholder="Internal order note"></textarea></div><div class="col-12"><button class="btn btn-primary">Save note</button></div></div></form>
@forelse($notes as $n)<div class="card card-body mb-2"><strong>{{ucfirst($n->note_type)}} · {{$n->noted_at?->format('d M Y, h:i A')}}</strong><p class="my-2" style="white-space:pre-wrap">{{$n->note}}</p><form method="POST" action="{{route('focus-zone-purchase-order-notes.destroy',[$order,$n])}}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></div>@empty<p>No notes recorded.</p>@endforelse{{$notes->links()}}</div>
@endsection
