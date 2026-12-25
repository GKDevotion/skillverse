@extends('layouts.app')
@section('content')
<div class="container py-4">
 <h2 class="h4">Focus Time Insights</h2>
 <p class="text-muted">Patterns from your recorded focus sessions over the last 90 days.</p>
 <div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Recorded minutes</div><div class="h3 mb-0">{{ number_format($minutes) }}</div></div></div></div>
  <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Active days</div><div class="h3 mb-0">{{ $activeDays }}</div></div></div></div>
  <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Sessions</div><div class="h3 mb-0">{{ $sessions->count() }}</div></div></div></div>
 </div>
 <div class="row g-3">
  <div class="col-lg-6"><div class="card h-100"><div class="card-body"><h3 class="h6">Focus minutes by weekday</h3>
   @foreach($weekdayLabels as $day=>$label)
    <div class="mb-2"><div class="d-flex justify-content-between small"><span>{{ $label }}</span><strong>{{ number_format($weekday[$day]) }} min</strong></div><div class="progress" style="height:8px"><div class="progress-bar" style="width: {{ $minutes>0?($weekday[$day]/$minutes*100):0 }}%"></div></div></div>
   @endforeach
   @if($minutes>0)<p class="small text-muted mb-0">Most recorded focus time: {{ $weekdayLabels[$bestDay] }}.</p>@endif
  </div></div></div>
  <div class="col-lg-6"><div class="card h-100"><div class="card-body"><h3 class="h6">Focus minutes by hour</h3>
   @foreach($hour as $h=>$value)
    @if($value>0)<div class="mb-2"><div class="d-flex justify-content-between small"><span>{{ sprintf('%02d:00',$h) }}–{{ sprintf('%02d:59',$h) }}</span><strong>{{ number_format($value) }} min</strong></div><div class="progress" style="height:8px"><div class="progress-bar" style="width: {{ $minutes>0?($value/$minutes*100):0 }}%"></div></div></div>@endif
   @endforeach
   @if($minutes>0)<p class="small text-muted mb-0">Peak recorded hour: {{ sprintf('%02d:00',$bestHour) }}.</p>@else<p class="text-muted mb-0">No focus sessions recorded in this period yet.</p>@endif
  </div></div></div>
 </div>
</div>
@endsection
