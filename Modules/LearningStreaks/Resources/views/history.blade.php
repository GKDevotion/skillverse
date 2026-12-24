@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h3 mb-4">My learning streaks</h1>
<div class="row g-3 mb-4">
@foreach(['Current streak'=>'current_streak','Longest streak'=>'longest_streak','Active days'=>'active_days'] as $label=>$key)
<div class="col-md-4"><div class="card h-100"><div class="card-body"><div class="text-muted">{{ $label }}</div><div class="display-6">{{ $summary[$key] }}</div></div></div></div>
@endforeach
</div>
<div class="card"><div class="card-header">Learning activity history</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Date</th><th>Recorded activities</th><th>Activity source</th></tr></thead><tbody>
@forelse($days as $day)<tr><td>{{ $day->activity_date->format('d M Y') }}</td><td>{{ $day->activity_count }}</td><td>{{ $day->source_type ?: 'Learning activity' }}</td></tr>@empty<tr><td colspan="3" class="text-center py-4">No learning activity recorded yet.</td></tr>@endforelse
</tbody></table></div><div class="card-body">{{ $days->links() }}</div></div></div>
@endsection
