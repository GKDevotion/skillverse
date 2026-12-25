@extends('layouts.app')
@section('content')
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div><h2 class="h4 mb-1">Focus Calendar</h2><p class="text-muted mb-0">Your recorded focus minutes by day.</p></div>
    <form method="GET" class="d-flex gap-2"><input class="form-control" type="month" name="month" value="{{ $start->format('Y-m') }}"><button class="btn btn-primary">View</button></form>
  </div>
  @php $first = $start->copy()->startOfWeek(); $last = $end->copy()->endOfWeek(); @endphp
  <div class="row row-cols-7 g-2 mb-3">
    @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)<div class="col text-center small fw-semibold text-muted">{{ $day }}</div>@endforeach
    @for($date=$first->copy(); $date->lte($last); $date->addDay())
      @php $key=$date->format('Y-m-d'); $minutes=$days[$key] ?? 0; @endphp
      <div class="col"><div class="border rounded p-2 text-center h-100 {{ $date->month !== $start->month ? 'bg-light text-muted' : '' }}">
        <div class="small">{{ $date->day }}</div>
        @if($minutes)<div class="fw-semibold text-success">{{ $minutes }}m</div>@else<div class="small text-muted">—</div>@endif
      </div></div>
    @endfor
  </div>
  <div class="alert alert-light border">Total this month: <strong>{{ $sessions->sum('completed_minutes') }} minutes</strong> across <strong>{{ $sessions->count() }} sessions</strong>.</div>
</div>
@endsection
