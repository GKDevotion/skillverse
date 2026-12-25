@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Focus Zone Inventory Insights</h2><p class="text-muted">Your current stock overview and movements from the last 30 days.</p>
<div class="row g-3 mb-4">
@foreach([['Inventory items',$summary->item_count??0],['Total units',$summary->total_units??0],['Low-stock items',$summary->low_stock_count??0],['Stock movements',$movementSummary->movement_count??0]] as $s)<div class="col-md-3"><div class="card card-body"><small class="text-muted">{{$s[0]}}</small><h3>{{$s[1]}}</h3></div></div>@endforeach
</div>
<div class="row g-4"><div class="col-lg-6"><h5>Inventory by type</h5><div class="table-responsive"><table class="table"><thead><tr><th>Type</th><th>Items</th><th>Units</th></tr></thead><tbody>@forelse($byType as $row)<tr><td>{{ucfirst($row->item_type)}}</td><td>{{$row->item_count}}</td><td>{{$row->total_units}}</td></tr>@empty<tr><td colspan="3">No inventory recorded.</td></tr>@endforelse</tbody></table></div></div>
<div class="col-lg-6"><h5>Stock movement (30 days)</h5><div class="card card-body"><div>Stock in: <strong>{{$movementSummary->stock_in??0}}</strong></div><div>Stock out: <strong>{{$movementSummary->stock_out??0}}</strong></div></div></div></div>
<h5 class="mt-4">Low-stock watchlist</h5><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Item</th><th>Current</th><th>Reorder level</th></tr></thead><tbody>@forelse($lowStock as $row)<tr><td>{{$row->item_name}}</td><td>{{$row->quantity}} {{$row->unit}}</td><td>{{$row->reorder_level}}</td></tr>@empty<tr><td colspan="3">No active low-stock items.</td></tr>@endforelse</tbody></table></div>
</div>
@endsection
