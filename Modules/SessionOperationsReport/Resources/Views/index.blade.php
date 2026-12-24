@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h2>Session Operations Report</h2>
    <p class="text-muted">Platform-wide booking status overview.</p>
    <div class="row g-3 mb-4">
        @foreach([['All bookings',$total],['Pending',$pending],['Approved',$approved],['Completed',$completed],['Cancelled',$cancelled],['No-show',$noShow]] as $metric)
        <div class="col-6 col-md-4 col-xl-2"><div class="card h-100"><div class="card-body"><div class="small text-muted">{{ $metric[0] }}</div><div class="fs-3 fw-semibold">{{ $metric[1] }}</div></div></div></div>
        @endforeach
    </div>
    <div class="card mb-4"><div class="card-body"><h5>Monthly booking volume</h5>
        @forelse($monthly as $row)
            <div class="d-flex justify-content-between border-bottom py-2"><span>{{ $row->month_key }}</span><strong>{{ $row->total }}</strong></div>
        @empty<p class="text-muted mb-0">No monthly data available.</p>@endforelse
    </div></div>
    <h5>Recent bookings</h5>
    <div class="table-responsive"><table class="table table-sm table-striped align-middle">
        <thead><tr><th>Booking</th><th>Instructor ID</th><th>Learner ID</th><th>Status</th><th>Created</th></tr></thead>
        <tbody>@forelse($recent as $row)<tr>
            <td>#{{ $row->id }}</td><td>{{ $row->instructor_id }}</td><td>{{ $row->learner_id }}</td>
            <td>{{ ucfirst(str_replace('_',' ',$row->status ?? 'unknown')) }}</td>
            <td>{{ \Illuminate\Support\Carbon::parse($row->created_at)->format('d M Y H:i') }}</td>
        </tr>@empty<tr><td colspan="5">No bookings found.</td></tr>@endforelse</tbody>
    </table></div>
</div>
@endsection
