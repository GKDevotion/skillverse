@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between flex-wrap gap-3 align-items-center mb-4"><div><h1 class="h3">Recommended for you</h1><p class="text-muted mb-0">Suggestions based on your selected learning interests.</p></div>
    <form method="POST" action="{{ route('recommendations.preferences') }}" class="d-flex align-items-center gap-2">@csrf
        <input type="hidden" name="personalization_enabled" value="0">
        <label class="form-check mb-0"><input class="form-check-input" type="checkbox" name="personalization_enabled" value="1" checked onchange="this.form.submit()"> Personalization on</label>
    </form></div>
    <div class="row g-3">
    @forelse($items as $item)
        <div class="col-md-6 col-lg-4"><article class="card h-100"><div class="card-body"><span class="badge text-bg-light">Suggested</span><h2 class="h5 mt-2">{{ $item->title }}</h2><p class="text-muted">{{ $item->summary }}</p><small class="text-muted">{{ $item->reason }}</small>@if($item->slug)<div class="mt-3"><a class="btn btn-outline-primary" href="{{ route('courses.show', $item->slug) }}">Explore course</a></div>@endif</div></article></div>
    @empty
        <div class="col-12"><div class="card card-body"><p class="mb-1">We need a little more learning activity before we can make useful suggestions.</p><a href="{{ route('explore') }}">Choose your interests</a></div></div>
    @endforelse
    </div>
</div>
@endsection
