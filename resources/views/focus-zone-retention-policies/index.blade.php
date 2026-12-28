@extends('layouts.app')
@section('content')
<div class="container py-4"><div class="d-flex justify-content-between mb-3"><h3>Retention Policies</h3><a class="btn btn-primary" href="{{ route('focus-zone.dispute-retention-policies.create') }}">Create policy</a></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Name</th><th>Category</th><th>Retention</th><th>Review interval</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($policies as $p)<tr><td>{{ $p->name }}</td><td>{{ $p->category }}</td><td>{{ $p->retention_days }} days</td><td>{{ $p->review_interval_days }} days</td><td>{{ $p->is_active?'Active':'Inactive' }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('focus-zone.dispute-retention-policies.edit',$p) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('focus-zone.dispute-retention-policies.status',$p) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">Toggle</button></form></td></tr>
@empty<tr><td colspan="6" class="text-center">No policies created.</td></tr>@endforelse</tbody></table></div>{{ $policies->links() }}</div>
@endsection
