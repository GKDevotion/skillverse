@extends('layouts.app')
@section('content')
<div class="container py-4">
 <h2 class="h4">Distraction Log</h2><p class="text-muted">Record interruptions to identify patterns without judging your productivity.</p>
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 <form method="POST" action="{{ route('distraction-log.store') }}" class="card card-body mb-4">
  @csrf <div class="row g-3">
   <div class="col-md-4"><label class="form-label">Category</label><select class="form-select" name="distraction_category_id"><option value="">Other / no category</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
   <div class="col-md-4"><label class="form-label">Or enter category label</label><input class="form-control" name="category_name" maxlength="80"></div>
   <div class="col-md-4"><label class="form-label">Occurred at</label><input class="form-control" type="datetime-local" name="occurred_at" value="{{ now()->format('Y-m-d\\TH:i') }}" required></div>
   <div class="col-md-4"><label class="form-label">Duration (minutes)</label><input class="form-control" type="number" min="0" max="1440" name="duration_minutes" value="0" required></div>
   <div class="col-md-8"><label class="form-label">What happened? (optional)</label><input class="form-control" name="description" maxlength="500" placeholder="Short note"></div>
  </div><button class="btn btn-primary mt-3 align-self-start">Save distraction</button>
 </form>
 <div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>When</th><th>Category</th><th>Note</th><th class="text-end">Minutes</th><th></th></tr></thead><tbody>
 @forelse($logs as $log)<tr><td>{{ $log->occurred_at?->format('d M Y, h:i A') }}</td><td>{{ $log->category_name ?: 'Uncategorized' }}</td><td>{{ $log->description ?: '—' }}</td><td class="text-end">{{ $log->duration_minutes }}</td><td><form method="POST" action="{{ route('distraction-log.destroy',$log) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
 @empty<tr><td colspan="5" class="text-center text-muted py-4">No distractions recorded yet.</td></tr>@endforelse
 </tbody></table></div><div>{{ $logs->links() }}</div>
</div>
@endsection
