@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h3">Your last 7 days</h1><p class="text-muted">{{ $summary['start']->format('d M') }} – {{ $summary['end']->format('d M Y') }}</p>
<div class="row g-3 mb-4"><div class="col-md-6"><div class="card"><div class="card-body"><div class="text-muted">Active days</div><div class="display-6">{{ $summary['active_days'] }}/7</div></div></div></div><div class="col-md-6"><div class="card"><div class="card-body"><div class="text-muted">Recorded activities</div><div class="display-6">{{ $summary['activity_count'] }}</div></div></div></div></div>
<div class="card"><div class="card-header">Daily activity</div><div class="card-body">@foreach($summary['days'] as $day)<div class="d-flex justify-content-between align-items-center border-bottom py-2"><span>{{ $day['date']->format('D, d M') }}</span><span class="badge text-bg-{{ $day['count'] ? 'success' : 'secondary' }}">{{ $day['count'] }} activities</span></div>@endforeach</div></div>
</div>
@endsection
