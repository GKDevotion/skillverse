@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Receive Inventory Purchases</h2><p class="text-muted">Receiving a linked purchase adds its requested quantity to your inventory exactly once.</p>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>@endif
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Item</th><th>Quantity</th><th>Status</th><th>Record receipt</th></tr></thead><tbody>
@forelse($requests as $p)<tr><td>{{$p->item_name}}</td><td>{{$p->quantity}} {{$p->unit}}</td><td>{{$p->status}}</td><td><form method="POST" action="{{route('focus-zone-receiving.receive',$p)}}" class="d-flex gap-2">@csrf
<input class="form-control form-control-sm" type="number" step="0.01" min="0" name="actual_unit_cost" placeholder="Actual unit cost (optional)" style="max-width:190px">
<button class="btn btn-sm btn-primary" onclick="return confirm('Confirm full receipt and add quantity to inventory?')">Receive stock</button></form>
@if(!$p->inventory_item_id)<small class="text-danger">No linked inventory item; cannot update stock.</small>@endif</td></tr>
@empty<tr><td colspan="4">No approved or ordered purchase requests awaiting receipt.</td></tr>@endforelse
</tbody></table></div>{{ $requests->links() }}
<h5 class="mt-4">Recent receipts</h5><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Request ID</th><th>Quantity</th><th>Actual unit cost</th><th>Received</th></tr></thead><tbody>
@forelse($receipts as $receipt)<tr><td>#{{$receipt->purchase_request_id}}</td><td>{{$receipt->quantity_received}}</td><td>{{$receipt->actual_unit_cost ? $receipt->currency.' '.$receipt->actual_unit_cost : '—'}}</td><td>{{$receipt->received_at?->format('d M Y, h:i A')}}</td></tr>@empty<tr><td colspan="4">No receipt records yet.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
