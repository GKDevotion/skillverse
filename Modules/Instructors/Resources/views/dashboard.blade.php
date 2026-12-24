@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Instructor portal</h1>
    @if(session('status')) <div class="alert alert-info">{{ session('status') }}</div> @endif
    <div class="card"><div class="card-body">
        <p>Application status:
            <strong>{{ $profile?->status ? ucfirst($profile->status) : 'Not applied' }}</strong>
        </p>
        @if($profile?->status === 'approved')
            <p>Your instructor profile is approved. Course authoring can now be enabled for this account.</p>
        @elseif($profile?->status === 'pending')
            <p>Your application is waiting for administrator review.</p>
        @else
            <form method="POST" action="{{ route('instructors.apply') }}">
                @csrf
                <div class="mb-3"><label class="form-label">Public name</label><input class="form-control" name="public_name" maxlength="120" required value="{{ old('public_name', $profile?->public_name) }}"></div>
                <div class="mb-3"><label class="form-label">Professional headline</label><input class="form-control" name="headline" maxlength="160" value="{{ old('headline', $profile?->headline) }}"></div>
                <div class="mb-3"><label class="form-label">Biography</label><textarea class="form-control" name="biography" rows="4">{{ old('biography', $profile?->biography) }}</textarea></div>
                <div class="mb-3"><label class="form-label">Website</label><input type="url" class="form-control" name="website_url" value="{{ old('website_url', $profile?->website_url) }}"></div>
                <button class="btn btn-primary">Submit application</button>
            </form>
        @endif
        @if($profile?->admin_notes)<hr><p><strong>Admin feedback:</strong> {{ $profile->admin_notes }}</p>@endif
    </div></div>
</div>
@endsection
