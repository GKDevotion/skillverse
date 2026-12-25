@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Stocktake Insights</h2><p class="text-muted">Variance summaries from stocktakes that have been applied.</p>
<div class="row g-3 mb-4">@foreach([['Counted item lines',$summary->counted_lines??0],['Lines with variance',$summary->variance_lines??0],['Surplus units',$summary->surplus_units??0],['Shortage units',$summary->shortage_units??0]] as $x)<div class="col-md-3"><div class="card card-body"><small class="text-muted">{{$x[0]}}</small><h3>{{$x[1]}}</h3></div></div>@endforeach</div>
<h5>Recent stocktakes</h5><div class="table-responsive"><table class="table"><thead><tr><th>Title</th><th>Counted on</th><th>Status</th><th>Applied</th></tr></thead><tbody>
@forelse($recent as $s)<tr><td>{{$s->title}}</td><td>{{$s->counted_on}}</td><td>{{$s->status}}</td><td>{{$s->applied_at??'—'}}</td></tr>@empty<tr><td colspan="4">No stocktakes yet.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
