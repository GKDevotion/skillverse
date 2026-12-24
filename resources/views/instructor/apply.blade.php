@extends('layouts.public')
@section('title', 'Become an instructor | SkillVerse')
@section('content')
<div class="container py-5"><div class="sv-auth-card mx-auto">
    <h1 class="h3 fw-bold">Become a SkillVerse instructor</h1><p class="text-secondary">Tell us about your experience. Applications are reviewed before publishing access is granted.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('instructor.apply.store') }}">@csrf
        <div class="mb-3"><label class="form-label">Professional headline</label><input class="form-control" name="headline" maxlength="160" required></div>
        <div class="mb-3"><label class="form-label">Expertise</label><input class="form-control" name="expertise" placeholder="e.g. Laravel, UI/UX, Digital Marketing" required></div>
        <div class="mb-3"><label class="form-label">Short biography</label><textarea class="form-control" name="bio" rows="5" maxlength="3000" required></textarea></div>
        <button class="btn btn-sv-primary">Submit application</button>
    </form>
</div></div>
@endsection
