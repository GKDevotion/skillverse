@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Retention Schedule</h3><div class="row g-3 mb-4">
@foreach(['total'=>'Assigned archives','overdue'=>'Overdue reviews','upcoming'=>'Not overdue','expiring'=>'Expiring in 30 days','legal_holds'=>'Active legal holds'] as $k=>$label)
<div class="col-6 col-lg"><div class="card h-100"><div class="card-body"><div class="small text-muted">{{ $label }}</div><div class="fs-3 fw-semibold">{{ $summary[$k] }}</div></div></div></div>
@endforeach</div><div class="alert alert-info">Informational schedule only. No archive is deleted and no legal disposal decision is made. Confirm applicable obligations and legal holds before taking action.</div>
<div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Archive</th><th>Policy</th><th>Next review</th><th>Retention expiry</th><th>Legal hold</th><th>Status</th></tr></thead><tbody>
@forelse($rows as $r)<tr><td>{{ $r->archive_id }}</td><td>{{ $r->policy_name }}</td><td>{{ $r->next_review->format('d M Y') }}</td><td>{{ $r->expiry_date->format('d M Y') }}</td><td>{{ $r->has_legal_hold?'Active hold':'No active hold' }}</td><td>{{ $r->is_overdue?'Overdue':'Upcoming' }}{{ $r->is_expiring?' · Expiring soon':'' }}</td></tr>@empty<tr><td colspan="6" class="text-center">No assigned archives.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
