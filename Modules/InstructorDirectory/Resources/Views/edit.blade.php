@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:850px">
    <h1 class="h3">My instructor profile</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <p>Profile status: <strong>{{ ucfirst($profile->status) }}</strong></p>
    <form method="POST" action="{{ route('instructor-directory.update') }}">@csrf @method('PUT')
        <div class="mb-3"><label class="form-label">Public name</label><input class="form-control" name="public_name" maxlength="120" value="{{ old('public_name', $profile->public_name) }}" required></div>
        <div class="mb-3"><label class="form-label">Professional headline</label><input class="form-control" name="headline" maxlength="160" value="{{ old('headline', $profile->headline) }}"></div>
        <div class="mb-3"><label class="form-label">Expertise (comma separated)</label><input class="form-control" name="expertise" maxlength="500" value="{{ old('expertise', $profile->expertise) }}"></div>
        <div class="mb-3"><label class="form-label">Biography</label><textarea class="form-control" name="bio" rows="5" maxlength="5000">{{ old('bio', $profile->bio) }}</textarea></div>
        <div class="mb-3"><label class="form-label">Website (HTTPS)</label><input class="form-control" type="url" name="website_url" value="{{ old('website_url', $profile->website_url) }}"></div>
        <button class="btn btn-primary">Save profile</button>
    </form>
</div>
@endsection
