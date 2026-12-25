@extends('layouts.app')
@section('content')
<div class="container py-4">
 <h2 class="h4">My Focus Milestones</h2><p class="text-muted">Set a target for a date range and monitor your recorded focus time.</p>
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 <div class="card mb-4"><div class="card-body">
  <form method="POST" action="{{ route('focus-milestones.store') }}">@csrf
   <div class="row g-3">
    <div class="col-md-6"><label class="form-label">Milestone title</label><input name="title" class="form-control" maxlength="120" required></div>
    <div class="col-md-3"><label class="form-label">Target minutes</label><input name="target_minutes" type="number" min="1" max="100000" class="form-control" required></div>
    <div class="col-md-3"><label class="form-label">Start date</label><input name="starts_on" type="date" class="form-control" required></div>
    <div class="col-md-3"><label class="form-label">End date</label><input name="ends_on" type="date" class="form-control" required></div>
    <div class="col-md-9"><label class="form-label">Description (optional)</label><input name="description" class="form-control" maxlength="2000"></div>
   </div><button class="btn btn-primary mt-3">Create milestone</button>
  </form>
 </div></div>
 <div class="row g-3">
 @forelse($milestones as $milestone)
  <div class="col-lg-6"><div class="card h-100"><div class="card-body">
   <div class="d-flex justify-content-between"><h3 class="h6">{{ $milestone->title }}</h3><span class="badge {{ $milestone->is_completed?'bg-success':'bg-secondary' }}">{{ $milestone->is_completed?'Completed':'In progress' }}</span></div>
   <p class="small text-muted">{{ $milestone->starts_on->format('d M Y') }} – {{ $milestone->ends_on->format('d M Y') }}</p>
   @if($milestone->description)<p>{{ $milestone->description }}</p>@endif
   <p class="mb-0">Target: {{ number_format($milestone->target_minutes) }} minutes</p>
   <form class="d-inline" method="POST" action="{{ route('focus-milestones.update',$milestone) }}">@csrf @method('PATCH')
    <input type="hidden" name="is_completed" value="{{ $milestone->is_completed?0:1 }}">
    <button class="btn btn-sm btn-outline-primary mt-2">{{ $milestone->is_completed?'Reopen':'Mark completed' }}</button>
   </form>
   <form class="d-inline" method="POST" action="{{ route('focus-milestones.destroy',$milestone) }}" onsubmit="return confirm('Delete this milestone?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger mt-2">Delete</button></form>
  </div></div></div>
 @empty <div class="col-12"><div class="alert alert-light border">No milestones yet. Create your first focus milestone above.</div></div> @endforelse
 </div>
 <div class="mt-3">{{ $milestones->links() }}</div>
</div>
@endsection
