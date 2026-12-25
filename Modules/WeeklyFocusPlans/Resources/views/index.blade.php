@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:800px"><h1 class="h3">Weekly Focus Plan</h1><p class="text-muted">Set a personal focus-time target for each day of the week.</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@php($days=[1=>'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday',6=>'Saturday',7=>'Sunday'])
<div class="card border-0 shadow-sm"><div class="card-body"><form method="POST" action="{{ route('weekly-focus-plans.update') }}">@csrf @method('PUT')
@foreach($days as $number=>$day)<div class="row align-items-center mb-3"><label class="col-6 col-form-label" for="day{{ $number }}">{{ $day }}</label><div class="col-6"><div class="input-group"><input id="day{{ $number }}" class="form-control" type="number" min="0" max="720" name="targets[{{ $number }}]" value="{{ old('targets.'.$number,$plans[$number]??60) }}"><span class="input-group-text">minutes</span></div></div></div>@endforeach
<button class="btn btn-primary">Save weekly plan</button></form></div></div>
<p class="small text-muted mt-3">These are planning targets only; this page does not change your daily targets or automatically schedule sessions.</p></div>
@endsection