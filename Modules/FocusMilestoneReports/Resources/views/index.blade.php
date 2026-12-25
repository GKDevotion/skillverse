@extends('layouts.app')
@section('content')
<div class="container py-4">
 <h2 class="h4">Focus Milestone Progress</h2><p class="text-muted">Progress is calculated from your saved focus sessions during each milestone's date range.</p>
 <div class="row g-3">
 @forelse($reports as $report)
  <div class="col-lg-6"><div class="card h-100"><div class="card-body">
   <h3 class="h6">{{ $report['milestone']->title }}</h3>
   <p class="small text-muted mb-2">{{ $report['milestone']->starts_on->format('d M Y') }} – {{ $report['milestone']->ends_on->format('d M Y') }}</p>
   <div class="d-flex justify-content-between small mb-1"><span>{{ number_format($report['minutes']) }} / {{ number_format($report['milestone']->target_minutes) }} minutes</span><strong>{{ $report['percent'] }}%</strong></div>
   <div class="progress" role="progressbar" aria-valuenow="{{ $report['percent'] }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width: {{ $report['percent'] }}%"></div></div>
   @if($report['minutes'] >= $report['milestone']->target_minutes)<span class="badge bg-success mt-2">Target reached</span>@endif
  </div></div></div>
 @empty <div class="col-12"><div class="alert alert-light border">Create a milestone to see progress here.</div></div> @endforelse
 </div>
</div>
@endsection
