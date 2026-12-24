@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Focus Insights</h1>
    <p class="text-muted mb-4">A simple view of the focus sessions you have recorded.</p>
    <form class="row g-2 mb-4">
        <div class="col-auto"><label class="form-label">From</label><input type="date" name="from" class="form-control" value="{{ $from->toDateString() }}"></div>
        <div class="col-auto"><label class="form-label">To</label><input type="date" name="to" class="form-control" value="{{ $to->toDateString() }}"></div>
        <div class="col-auto d-flex align-items-end"><button class="btn btn-primary">Apply</button></div>
    </form>
    <div class="row g-3 mb-4">
        <div class="col-md-6"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Focus time</div><div class="display-6">{{ number_format($totalMinutes) }} <small class="fs-6">min</small></div></div></div></div>
        <div class="col-md-6"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Sessions</div><div class="display-6">{{ number_format($sessionCount) }}</div></div></div></div>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5">Daily breakdown</h2>
        <div class="table-responsive"><table class="table mb-0"><thead><tr><th>Date</th><th>Focus minutes</th><th>Sessions</th></tr></thead><tbody>
        @forelse($daily as $day)<tr><td>{{ \Illuminate\Support\Carbon::parse($day->day)->format('D, d M Y') }}</td><td>{{ number_format($day->minutes) }}</td><td>{{ $day->sessions }}</td></tr>
        @empty<tr><td colspan="3" class="text-muted text-center py-4">No focus sessions in this date range.</td></tr>@endforelse
        </tbody></table></div>
    </div></div>
</div>
@endsection
