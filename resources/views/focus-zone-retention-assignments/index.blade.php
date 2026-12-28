@extends('layouts.app')
@section('content')
<div class="container py-4"><h3>Retention Policy Assignments</h3>@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card mb-4"><div class="card-body"><form id="assign-form" method="POST" action="#" class="row g-2">@csrf
<div class="col-md-2"><input class="form-control" type="number" min="1" name="archive_id" placeholder="Archive ID" required></div>
<div class="col-md-3"><select class="form-select" name="policy_id" required><option value="">Select policy</option>@foreach($policies as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
<div class="col-md-5"><input class="form-control" name="notes" placeholder="Optional notes"></div><div class="col-md-2"><button class="btn btn-primary w-100">Assign</button></div></form>
<script>document.getElementById('assign-form').addEventListener('submit',function(e){e.preventDefault();this.action=@json(url('/my-focus-zone-dispute-retention-assignments'))+'/'+encodeURIComponent(this.elements.archive_id.value);this.submit();});</script>
</div></div>
<div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Archive ID</th><th>Policy</th><th>Assigned</th><th>Notes</th></tr></thead><tbody>
@forelse($assignments as $a)<tr><td>{{ $a->archive_id }}</td><td>{{ $a->policy?->name??'Unavailable' }}</td><td>{{ $a->assigned_at?->format('d M Y') }}</td><td>{{ $a->notes }}</td></tr>@empty<tr><td colspan="4" class="text-center">No assignments.</td></tr>@endforelse
</tbody></table></div>{{ $assignments->links() }}</div>
@endsection
