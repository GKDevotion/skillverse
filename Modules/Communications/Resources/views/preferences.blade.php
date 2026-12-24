@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:760px">
<h1 class="h3 mb-3">Email preferences</h1>
@if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('notifications.preferences.update') }}">@csrf @method('PUT')
@foreach(['email_product_updates'=>'Product updates','email_learning_reminders'=>'Learning reminders','email_community_activity'=>'Community activity'] as $field=>$label)
<div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="{{ $field }}" value="1" id="{{ $field }}" @checked($preferences->{$field})><label class="form-check-label" for="{{ $field }}">{{ $label }}</label></div>
@endforeach
<button class="btn btn-primary">Save preferences</button></form>
</div>
@endsection
