@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Meet our instructors</h1>
    <form method="GET" class="row g-2 mb-4"><div class="col-md-9"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Search name, expertise or headline"></div><div class="col-md-3"><button class="btn btn-primary w-100">Search</button></div></form>
    <div class="row g-3">
    @forelse($profiles as $profile)
        <div class="col-md-4"><div class="card h-100"><div class="card-body">
            <h2 class="h5">{{ $profile->public_name ?: 'Instructor' }}</h2>
            @if($profile->headline)<p class="text-muted">{{ $profile->headline }}</p>@endif
            @if($profile->expertise)<p>{{ $profile->expertise }}</p>@endif
            <a class="btn btn-outline-primary btn-sm" href="{{ route('instructors.public-profile', $profile->user_id) }}">View profile</a>
        </div></div></div>
    @empty <p>No approved instructor profiles found.</p> @endforelse
    </div>{{ $profiles->links() }}
</div>
@endsection
