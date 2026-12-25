@extends('layouts.app')
@section('content')
<div class="container py-4">
 <h2 class="h4">My Distraction Strategies</h2><p class="text-muted">Collect practical approaches that help you return to focused work.</p>
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 <form method="POST" action="{{ route('distraction-strategies.store') }}" class="card card-body mb-4">
  @csrf <div class="row g-3">
   <div class="col-md-5"><label class="form-label">Strategy title</label><input name="title" class="form-control" maxlength="120" required></div>
   <div class="col-md-3"><label class="form-label">Type</label><select name="strategy_type" class="form-select"><option value="general">General</option><option value="environment">Environment</option><option value="planning">Planning</option><option value="device">Device</option><option value="break">Break</option></select></div>
   <div class="col-md-4"><label class="form-label">Description</label><input name="description" class="form-control" maxlength="2000"></div>
  </div><button class="btn btn-primary mt-3 align-self-start">Save strategy</button>
 </form>
 <div class="row g-3">
 @forelse($strategies as $strategy)
  <div class="col-lg-6"><div class="card h-100"><div class="card-body">
   <div class="d-flex justify-content-between"><h3 class="h6">{{ $strategy->title }}</h3><span class="badge {{ $strategy->is_active?'bg-success':'bg-secondary' }}">{{ $strategy->is_active?'Active':'Paused' }}</span></div>
   <div class="small text-muted text-capitalize mb-2">{{ str_replace('_',' ',$strategy->strategy_type) }}</div>
   <p>{{ $strategy->description ?: 'No description added.' }}</p>
   <form class="d-inline" method="POST" action="{{ route('distraction-strategies.update',$strategy) }}">@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $strategy->is_active?0:1 }}"><button class="btn btn-sm btn-outline-primary">{{ $strategy->is_active?'Pause':'Activate' }}</button></form>
   <form class="d-inline" method="POST" action="{{ route('distraction-strategies.destroy',$strategy) }}" onsubmit="return confirm('Delete this strategy?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
  </div></div></div>
 @empty <div class="col-12"><div class="alert alert-light border">No strategies saved yet.</div></div> @endforelse
 </div>
</div>
@endsection
