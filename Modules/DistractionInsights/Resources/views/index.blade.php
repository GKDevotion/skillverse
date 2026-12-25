@extends('layouts.app')
@section('content')
<div class="container py-4">
 <h2 class="h4">Distraction Insights</h2><p class="text-muted">A private summary of your logged interruptions over the last 30 days.</p>
 <div class="row g-3 mb-4">
  <div class="col-md-6"><div class="card"><div class="card-body"><div class="small text-muted">Distraction records</div><div class="h3 mb-0">{{ number_format($total) }}</div></div></div></div>
  <div class="col-md-6"><div class="card"><div class="card-body"><div class="small text-muted">Recorded interruption time</div><div class="h3 mb-0">{{ number_format($minutes) }} min</div></div></div></div>
 </div>
 <div class="row g-3">
  <div class="col-lg-6"><div class="card h-100"><div class="card-body"><h3 class="h6">By category</h3>
   <div class="table-responsive"><table class="table table-sm"><thead><tr><th>Category</th><th class="text-end">Events</th><th class="text-end">Minutes</th></tr></thead><tbody>
   @forelse($byCategory as $item)<tr><td>{{ $item->category_name ?: 'Uncategorized' }}</td><td class="text-end">{{ $item->event_count }}</td><td class="text-end">{{ $item->total_minutes }}</td></tr>@empty<tr><td colspan="3" class="text-muted">No records yet.</td></tr>@endforelse
   </tbody></table></div>
  </div></div></div>
  <div class="col-lg-6"><div class="card h-100"><div class="card-body"><h3 class="h6">Daily overview</h3>
   <div class="table-responsive"><table class="table table-sm"><thead><tr><th>Date</th><th class="text-end">Events</th><th class="text-end">Minutes</th></tr></thead><tbody>
   @forelse($daily as $item)<tr><td>{{ \Illuminate\Support\Carbon::parse($item->day)->format('d M Y') }}</td><td class="text-end">{{ $item->event_count }}</td><td class="text-end">{{ $item->total_minutes }}</td></tr>@empty<tr><td colspan="3" class="text-muted">No records yet.</td></tr>@endforelse
   </tbody></table></div>
  </div></div></div>
 </div>
 <p class="small text-muted mt-3">Insights depend on interruptions you choose to record. They are not a measure of ability or performance.</p>
</div>
@endsection
