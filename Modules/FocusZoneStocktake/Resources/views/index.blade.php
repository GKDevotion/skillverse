@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Inventory Stocktakes</h2><p class="text-muted">Create a count session from a snapshot of your active inventory, then enter the quantities physically counted.</p>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>@endif
<div class="card card-body mb-4"><form method="POST" action="{{route('focus-zone-stocktake.store')}}" class="row g-2">@csrf
<div class="col-md-6"><input class="form-control" name="title" placeholder="Stocktake title (e.g. December count)" required maxlength="150"></div>
<div class="col-md-3"><input class="form-control" type="date" name="counted_on" value="{{date('Y-m-d')}}" required></div>
<div class="col-md-3"><button class="btn btn-primary w-100">Create stocktake</button></div></form><small class="text-muted mt-2">Active inventory items at creation are included. New items added later are not added to this snapshot.</small></div>
<div class="table-responsive"><table class="table"><thead><tr><th>Stocktake</th><th>Date</th><th>Items</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($stocktakes as $s)<tr><td>{{$s->title}}</td><td>{{$s->counted_on?->format('d M Y')}}</td><td>{{$s->lines_count}}</td><td>{{$s->status}}</td><td><a class="btn btn-sm btn-outline-primary" href="{{route('focus-zone-stocktake.show',$s)}}">Open</a></td></tr>
@empty<tr><td colspan="5">No stocktakes yet.</td></tr>@endforelse</tbody></table></div>{{ $stocktakes->links() }}</div>
@endsection
