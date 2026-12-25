@extends('layouts.app')
@section('content')
<div class="container py-4">
 <h2 class="h4">Return-to-Focus Log</h2><p class="text-muted">Record what helped you resume after an interruption.</p>
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 <form method="POST" action="{{ route('distraction-recovery.store') }}" class="card card-body mb-4">
  @csrf <div class="row g-3">
   <div class="col-md-4"><label class="form-label">Related distraction (optional)</label><select class="form-select" name="distraction_log_id"><option value="">Not linked</option>@foreach($logs as $log)<option value="{{ $log->id }}">#{{ $log->id }} · {{ $log->category_name ?: 'Uncategorized' }} · {{ $log->occurred_at?->format('d M H:i') }}</option>@endforeach</select></div>
   <div class="col-md-4"><label class="form-label">Action taken</label><input class="form-control" name="action_taken" maxlength="160" required placeholder="e.g. Muted notifications"></div>
   <div class="col-md-4"><label class="form-label">Minutes to return (optional)</label><input class="form-control" type="number" min="0" max="1440" name="return_to_focus_minutes"></div>
   <div class="col-md-8"><label class="form-label">Reflection (optional)</label><input class="form-control" name="reflection" maxlength="2000"></div>
   <div class="col-md-4"><label class="form-label">Recorded at</label><input class="form-control" type="datetime-local" name="recorded_at" value="{{ now()->format('Y-m-d\\TH:i') }}" required></div>
  </div><button class="btn btn-primary mt-3 align-self-start">Record recovery action</button>
 </form>
 <div class="list-group">
 @forelse($actions as $action)
  <div class="list-group-item">
   <div class="d-flex justify-content-between gap-2"><strong>{{ $action->action_taken }}</strong><small class="text-muted">{{ $action->recorded_at?->format('d M Y, h:i A') }}</small></div>
   @if($action->return_to_focus_minutes!==null)<div class="small text-muted">Return time: {{ $action->return_to_focus_minutes }} minutes</div>@endif
   @if($action->reflection)<p class="mb-2">{{ $action->reflection }}</p>@endif
   <form method="POST" action="{{ route('distraction-recovery.destroy',$action) }}" onsubmit="return confirm('Delete this entry?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
  </div>
 @empty <div class="list-group-item text-muted">No recovery actions recorded yet.</div> @endforelse
 </div><div class="mt-3">{{ $actions->links() }}</div>
</div>
@endsection
