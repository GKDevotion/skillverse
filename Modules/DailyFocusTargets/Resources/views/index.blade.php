@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:760px"><h1 class="h3">Daily Focus Target</h1><p class="text-muted">{{ now()->format('l, d F Y') }}</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="card"><div class="card-body"><div class="d-flex justify-content-between"><span>Recorded focus today</span><strong>{{ $minutes }} / {{ $target->target_minutes }} min</strong></div><div class="progress my-3" style="height:12px"><div class="progress-bar" style="width:{{ $progress }}%"></div></div><h4>{{ $progress }}%</h4>
<form method="POST" action="{{ route('daily-focus-targets.update') }}" class="row g-2">@csrf @method('PUT')<div class="col-8"><input class="form-control" type="number" name="target_minutes" min="5" max="720" value="{{ old('target_minutes',$target->target_minutes) }}" required></div><div class="col-4"><button class="btn btn-primary w-100">Update</button></div></form></div></div>
<p class="small text-muted mt-3">Progress sums completed_minutes for your sessions created today. It is not a live timer.</p></div>
@endsection