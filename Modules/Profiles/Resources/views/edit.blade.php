@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:800px">
    <h1 class="h3 mb-4">Edit your profile</h1>
    <form method="POST" action="{{ route('profiles.update') }}" class="card card-body">@csrf @method('PUT')
        <label class="form-label">Display name</label><input class="form-control mb-3" name="display_name" maxlength="120" value="{{ old('display_name', $profile->display_name) }}">
        <label class="form-label">Headline</label><input class="form-control mb-3" name="headline" maxlength="160" value="{{ old('headline', $profile->headline) }}">
        <label class="form-label">About you</label><textarea class="form-control mb-3" name="bio" rows="5" maxlength="3000">{{ old('bio', $profile->bio) }}</textarea>
        <label class="form-label">Website</label><input class="form-control mb-3" type="url" name="website_url" value="{{ old('website_url', $profile->website_url) }}">
        <label class="form-label">Location label (optional)</label><input class="form-control mb-3" name="location_label" maxlength="120" value="{{ old('location_label', $profile->location_label) }}">
        <label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_public" value="1" {{ old('is_public', $profile->is_public ?? true) ? 'checked' : '' }}> <span class="form-check-label">Make profile public</span></label>
        <button class="btn btn-primary align-self-start">Save profile</button>
    </form>
</div>
@endsection
