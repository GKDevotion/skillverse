@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="mb-4"><p class="small text-uppercase text-muted mb-1">Build a learning habit</p><h1 class="h3">Daily challenges</h1></div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="row g-3">
    @forelse($challenges as $challenge)
        @php($done = $challenge->completions->isNotEmpty())
        <div class="col-md-6 col-lg-4"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <span class="badge bg-light text-dark">{{ ucfirst(str_replace('_',' ',$challenge->challenge_type)) }}</span>
            <h2 class="h5 mt-3">{{ $challenge->title }}</h2><p class="text-muted">{{ $challenge->description }}</p>
            <div class="d-flex justify-content-between align-items-center"><span class="small fw-semibold">+{{ $challenge->points_reward }} points</span>
            @if($done)<span class="badge bg-success">Completed</span>@else<form method="POST" action="{{ route('challenges.complete',$challenge) }}">@csrf<button class="btn btn-sm btn-primary">Mark complete</button></form>@endif
            </div>
        </div></div></div>
    @empty<div class="col-12"><div class="alert alert-light border">No challenges are available today.</div></div>@endforelse
    </div><div class="mt-4">{{ $challenges->links() }}</div>
</div>
@endsection
