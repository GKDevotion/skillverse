@extends('layouts.app')
@section('content')
<div class="container py-5" style="max-width:850px">
    <h1 class="h2">{{ $profile->public_name ?: 'Instructor' }}</h1>
    @if($profile->headline)<p class="lead">{{ $profile->headline }}</p>@endif
    @if($profile->expertise)<p><strong>Expertise:</strong> {{ $profile->expertise }}</p>@endif
    @if($profile->bio)<div class="mt-4">{!! nl2br(e($profile->bio)) !!}</div>@endif
    @if($profile->website_url)<p class="mt-3"><a href="{{ $profile->website_url }}" target="_blank" rel="noopener noreferrer">Visit website</a></p>@endif
</div>
@endsection
