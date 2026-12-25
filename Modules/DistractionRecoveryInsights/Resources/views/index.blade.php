@extends('layouts.app')
@section('content')
<div class="container py-4">
 <h2 class="h4">Distraction & Recovery Summary</h2><p class="text-muted">Your last seven days of self-recorded interruptions and recovery actions.</p>
 <div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="small text-muted">Distractions</div><div class="h3 mb-0">{{ $distractionCount }}</div></div></div></div>
  <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="small text-muted">Interruption minutes</div><div class="h3 mb-0">{{ $distractionMinutes }}</div></div></div></div>
  <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="small text-muted">Recovery actions</div><div class="h3 mb-0">{{ $recoveryCount }}</div></div></div></div>
  <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="small text-muted">Average return time</div><div class="h3 mb-0">{{ $averageReturn }} min</div></div></div></div>
 </div>
 <div class="row g-3">
  <div class="col-lg-6"><div class="card h-100"><div class="card-body"><h3 class="h6">Most logged categories</h3>
   @forelse($topCategories as $category)<div class="d-flex justify-content-between border-bottom py-2"><span>{{ $category->label }}</span><strong>{{ $category->total }}</strong></div>@empty<p class="text-muted mb-0">No distraction records this week.</p>@endforelse
  </div></div></div>
  <div class="col-lg-6"><div class="card h-100"><div class="card-body"><h3 class="h6">Recent recovery actions</h3>
   @forelse($recentActions as $action)<div class="border-bottom py-2"><strong>{{ $action->action_taken }}</strong><div class="small text-muted">{{ $action->recorded_at?->format('d M, h:i A') }} @if($action->return_to_focus_minutes!==null) · {{ $action->return_to_focus_minutes }} min to return @endif</div></div>@empty<p class="text-muted mb-0">No recovery actions this week.</p>@endforelse
  </div></div></div>
 </div>
 <p class="small text-muted mt-3">This summary reflects only entries you recorded. It is intended for personal reflection, not performance scoring.</p>
</div>
@endsection
