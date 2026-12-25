@extends('layouts.app')
@section('content')
<div class="container py-4">
 <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div><h2 class="h4 mb-1">Focus Period Comparison</h2><p class="text-muted mb-0">Compare your recorded focus time with the previous period.</p></div>
  <form method="GET"><select class="form-select" name="period" onchange="this.form.submit()"><option value="week" @selected($period==='week')>Weekly</option><option value="month" @selected($period==='month')>Monthly</option></select></form>
 </div>
 <div class="row g-3">
  <div class="col-md-6"><div class="card h-100"><div class="card-body"><div class="text-muted small">{{ $previousLabel }}</div><div class="display-6">{{ number_format($previousMinutes) }}</div><div class="text-muted">minutes · {{ $previousCount }} sessions</div></div></div></div>
  <div class="col-md-6"><div class="card h-100"><div class="card-body"><div class="text-muted small">{{ $currentLabel }}</div><div class="display-6">{{ number_format($currentMinutes) }}</div><div class="text-muted">minutes · {{ $currentCount }} sessions</div></div></div></div>
 </div>
 <div class="card mt-3"><div class="card-body">
  <h3 class="h6">Change in focus time</h3>
  @if($change===null)<p class="mb-0 text-muted">No previous-period focus minutes available for percentage comparison.</p>
  @else <p class="mb-0"><strong>{{ $change>0?'+':'' }}{{ $change }}%</strong> compared with the previous period.</p>@endif
 </div></div>
</div>
@endsection
