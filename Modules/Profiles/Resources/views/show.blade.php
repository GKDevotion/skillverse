@extends('layouts.public')
@section('content')
<section class="container py-5" style="max-width:850px">
    <div class="card card-body">
        <h1 class="h2">{{ $profile?->display_name ?: $user->name }}</h1>
        @if($profile?->headline)<p class="lead text-muted">{{ $profile->headline }}</p>@endif
        @if($profile?->location_label)<p class="small text-muted">{{ $profile->location_label }}</p>@endif
        @if($profile?->bio)<div class="mt-3">{!! nl2br(e($profile->bio)) !!}</div>@endif
        @if($profile?->website_url)<p class="mt-3"><a href="{{ $profile->website_url }}" rel="nofollow noopener" target="_blank">Visit website</a></p>@endif
        @if(auth()->id() === $user->id)<a class="btn btn-outline-primary align-self-start mt-3" href="{{ route('profiles.edit') }}">Edit profile</a>@endif
    </div>
    <p class="small text-muted mt-3">Only information you choose to make public is shown here. Learning history and private account details are not displayed.</p>
</section>
@endsection
