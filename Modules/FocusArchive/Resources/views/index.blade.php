@extends('layouts.app')
@section('content')
<div class="container py-4">
 <h2 class="h4">Focus Session Archive</h2>
 <p class="text-muted">Search and review your own recorded focus sessions.</p>
 <form method="GET" class="card card-body mb-3">
  <div class="row g-2 align-items-end">
   <div class="col-md-3"><label class="form-label">From</label><input class="form-control" type="date" name="from" value="{{ $data['from'] ?? '' }}"></div>
   <div class="col-md-3"><label class="form-label">To</label><input class="form-control" type="date" name="to" value="{{ $data['to'] ?? '' }}"></div>
   <div class="col-md-3"><label class="form-label">Exact minutes</label><input class="form-control" type="number" min="0" name="q" value="{{ $data['q'] ?? '' }}" placeholder="e.g. 25"></div>
   <div class="col-md-3 d-flex gap-2"><button class="btn btn-primary">Filter</button><a class="btn btn-outline-secondary" href="{{ route('focus-archive.index') }}">Reset</a></div>
  </div>
 </form>
 <div class="alert alert-light border">Filtered total: <strong>{{ number_format($total) }} minutes</strong> · <strong>{{ $sessions->total() }}</strong> sessions</div>
 <div class="table-responsive"><table class="table table-striped align-middle">
  <thead><tr><th>Session</th><th>Date & time</th><th class="text-end">Minutes</th></tr></thead><tbody>
  @forelse($sessions as $session)
   <tr><td>#{{ $session->id }}</td><td>{{ $session->created_at?->format('d M Y, h:i A') }}</td><td class="text-end">{{ number_format($session->completed_minutes) }}</td></tr>
  @empty <tr><td colspan="3" class="text-center text-muted py-4">No sessions match these filters.</td></tr> @endforelse
  </tbody></table></div>
 <div>{{ $sessions->links() }}</div>
</div>
@endsection
