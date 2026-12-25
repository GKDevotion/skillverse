@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Focus Zone Purchase Requests</h2><p class="text-muted">Plan supply purchases and track their status. Requests do not place orders or make payments.</p>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
<div class="card mb-4"><div class="card-body"><h5>New purchase request</h5><form method="POST" action="{{route('focus-zone-purchases.store')}}">@csrf
<div class="row g-2"><div class="col-md-3"><input class="form-control" name="item_name" placeholder="Item name" required maxlength="150"></div>
<div class="col-md-2"><select class="form-select" name="inventory_item_id"><option value="">Not linked to stock</option>@foreach($items as $i)<option value="{{$i->id}}">{{$i->item_name}}</option>@endforeach</select></div>
<div class="col-md-2"><select class="form-select" name="supplier_id"><option value="">Supplier not selected</option>@foreach($suppliers as $s)<option value="{{$s->id}}">{{$s->supplier_name}}</option>@endforeach</select></div>
<div class="col-md-1"><input class="form-control" type="number" name="quantity" min="1" value="1" required></div>
<div class="col-md-1"><input class="form-control" name="unit" value="piece" required maxlength="30"></div>
<div class="col-md-2"><input class="form-control" type="number" step="0.01" min="0" name="estimated_unit_cost" placeholder="Unit cost"></div>
<div class="col-md-1"><input class="form-control" name="currency" value="INR" maxlength="3" required></div>
<div class="col-md-3"><input class="form-control" type="date" name="needed_by"></div><div class="col-md-9"><input class="form-control" name="notes" placeholder="Notes (optional)"></div>
<div class="col-12"><button class="btn btn-primary">Create request</button></div></div></form></div></div>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Item</th><th>Qty</th><th>Estimate</th><th>Needed by</th><th>Status</th><th>Update</th></tr></thead><tbody>
@forelse($requests as $p)<tr><td><strong>{{$p->item_name}}</strong><div class="small text-muted">{{$p->notes}}</div></td><td>{{$p->quantity}} {{$p->unit}}</td><td>{{$p->estimated_unit_cost ? $p->currency.' '.$p->estimated_unit_cost : '—'}}</td><td>{{$p->needed_by?->format('d M Y') ?? '—'}}</td><td><span class="badge bg-secondary">{{ucfirst($p->status)}}</span></td><td><form method="POST" action="{{route('focus-zone-purchases.status',$p)}}" class="d-flex gap-1">@csrf @method('PATCH')<select class="form-select form-select-sm" name="status">@foreach(['requested','approved','ordered','received','cancelled'] as $st)<option value="{{$st}}" @selected($p->status===$st)>{{$st}}</option>@endforeach</select><button class="btn btn-sm btn-outline-primary">Save</button></form></td></tr>
@empty<tr><td colspan="6">No purchase requests.</td></tr>@endforelse</tbody></table></div>{{ $requests->links() }}</div>
@endsection
