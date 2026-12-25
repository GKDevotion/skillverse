@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Purchase Order Checklist</h2><p>{{$order->order_number}} · {{$order->item_name}}</p><a class="btn btn-outline-secondary mb-3" href="{{route('focus-zone-purchase-orders.show',$order)}}">Back to order</a>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
@php($done=$items->where('is_completed',true)->count())
<div class="progress mb-3" role="progressbar" aria-valuenow="{{$items->count()?round($done/$items->count()*100):0}}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width:{{$items->count()?round($done/$items->count()*100):0}}%">{{$done}} / {{$items->count()}}</div></div>
@foreach($items as $item)<form method="POST" action="{{route('focus-zone-purchase-order-checklist.update',[$order,$item])}}" class="card card-body mb-2">@csrf @method('PATCH')
<div class="d-flex flex-wrap justify-content-between gap-2 align-items-center"><label class="form-check-label"><input class="form-check-input me-2" type="checkbox" name="is_completed" value="1" {{$item->is_completed?'checked':''}} onchange="this.form.querySelector('[name=is_completed]').value=this.checked?'1':'0';this.form.requestSubmit();"> {{$item->label}}</label><small class="text-muted">{{$item->completed_at?->format('d M Y')??''}}</small></div><input type="hidden" name="is_completed" value="{{$item->is_completed?1:0}}"><input class="form-control form-control-sm mt-2" name="note" value="{{$item->note}}" placeholder="Optional note"><button class="btn btn-sm btn-outline-primary mt-2 align-self-start">Save</button></form>@endforeach
</div>
@endsection
