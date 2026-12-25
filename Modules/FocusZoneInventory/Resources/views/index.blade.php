@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Focus Zone Inventory</h2><p class="text-muted">Track equipment, supplies and materials kept in your study or work zones.</p>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
<div class="card mb-4"><div class="card-body"><h5>Add inventory item</h5><form method="POST" action="{{route('focus-zone-inventory.store')}}">@csrf
<div class="row g-2">
<div class="col-md-3"><input class="form-control" name="item_name" maxlength="150" placeholder="Item name" required></div>
<div class="col-md-2"><select class="form-select" name="focus_zone_id"><option value="">General</option>@foreach($zones as $z)<option value="{{$z->id}}">{{$z->name}}</option>@endforeach</select></div>
<div class="col-md-2"><select class="form-select" name="item_type">@foreach(['equipment','supplies','stationery','technology','furniture','other'] as $v)<option value="{{$v}}">{{ucfirst($v)}}</option>@endforeach</select></div>
<div class="col-md-1"><input class="form-control" type="number" name="quantity" min="0" value="1" required></div>
<div class="col-md-1"><input class="form-control" name="unit" maxlength="30" value="piece" required></div>
<div class="col-md-1"><input class="form-control" type="number" name="reorder_level" min="0" value="0" title="Reorder level"></div>
<div class="col-md-2"><button class="btn btn-primary w-100">Add item</button></div>
<div class="col-md-6"><input class="form-control" name="storage_location" maxlength="120" placeholder="Storage location (optional)"></div>
<div class="col-md-6"><input class="form-control" name="notes" maxlength="2000" placeholder="Notes (optional)"></div>
</div></form></div></div>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Item</th><th>Zone</th><th>Stock</th><th>Reorder at</th><th>Status</th><th>Stock movement</th><th></th></tr></thead><tbody>
@forelse($items as $item)<tr><td><strong>{{$item->item_name}}</strong><div class="small text-muted">{{ucfirst($item->item_type)}} · {{$item->storage_location}}</div></td><td>{{$item->zone?->name ?? 'General'}}</td><td>{{$item->quantity}} {{$item->unit}}</td><td>{{$item->reorder_level}}</td><td>@if($item->quantity <= $item->reorder_level)<span class="badge bg-warning text-dark">Low stock</span>@else<span class="badge bg-success">In stock</span>@endif</td>
<td><form method="POST" action="{{route('focus-zone-inventory.movement',$item)}}" class="d-flex gap-1">@csrf
<select class="form-select form-select-sm" name="movement_type"><option value="in">Stock in</option><option value="out">Stock out</option></select>
<input class="form-control form-control-sm" type="number" name="quantity" min="1" placeholder="Qty" required style="max-width:80px">
<input type="hidden" name="movement_date" value="{{now()->toDateString()}}"><button class="btn btn-sm btn-outline-primary">Save</button></form></td>
<td><form method="POST" action="{{route('focus-zone-inventory.toggle',$item)}}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">{{$item->is_active?'Pause':'Activate'}}</button></form><form method="POST" action="{{route('focus-zone-inventory.destroy',$item)}}" onsubmit="return confirm('Delete item and history?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger mt-1">Delete</button></form></td></tr>
@empty<tr><td colspan="7">No inventory items yet.</td></tr>@endforelse</tbody></table></div>{{ $items->links() }}</div>
@endsection
