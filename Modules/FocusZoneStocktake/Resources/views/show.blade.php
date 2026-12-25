@extends('layouts.app')
@section('content')
<div class="container py-4"><div class="d-flex justify-content-between align-items-center flex-wrap gap-2"><div><h2>{{$stocktake->title}}</h2><div class="text-muted">{{$stocktake->counted_on?->format('d M Y')}} · Status: {{$stocktake->status}}</div></div><a class="btn btn-outline-secondary" href="{{route('focus-zone-stocktake.index')}}">Back</a></div>
@if(session('success'))<div class="alert alert-success mt-3">{{session('success')}}</div>@endif
@if($errors->any())<div class="alert alert-danger mt-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>@endif
<div class="alert alert-warning mt-3">Applying this stocktake replaces current inventory quantities with the counted quantities. Review all entries carefully. This action cannot be edited after application.</div>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Inventory item</th><th>Snapshot qty</th><th>Counted qty</th><th>Variance</th><th>Note</th><th></th></tr></thead><tbody>
@foreach($lines as $line)<tr><td>{{$items[$line->inventory_item_id]??'Item #'.$line->inventory_item_id}}</td><td>{{$line->system_quantity}}</td><td>
@if($stocktake->status==='draft')<form method="POST" action="{{route('focus-zone-stocktake.line.update',[$stocktake,$line])}}" class="d-flex gap-1">@csrf @method('PUT')<input class="form-control form-control-sm" type="number" min="0" name="counted_quantity" value="{{$line->counted_quantity}}" required style="max-width:110px"><input class="form-control form-control-sm" name="note" value="{{$line->note}}" placeholder="Note"><button class="btn btn-sm btn-outline-primary">Save</button></form>
@else{{$line->counted_quantity}}@endif</td><td>{{$line->counted_quantity===null?'—':$line->counted_quantity-$line->system_quantity}}</td><td>@if($stocktake->status!=='draft'){{$line->note}}@endif</td><td></td></tr>@endforeach
</tbody></table></div>
@if($stocktake->status==='draft')<form method="POST" action="{{route('focus-zone-stocktake.apply',$stocktake)}}" onsubmit="return confirm('Apply all counted quantities to inventory? This cannot be undone.')">@csrf<button class="btn btn-danger">Apply stocktake to inventory</button></form>@else<div class="alert alert-success">Applied on {{$stocktake->applied_at?->format('d M Y, h:i A')}}.</div>@endif
</div>
@endsection
