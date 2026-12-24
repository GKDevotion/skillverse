@extends('layouts.public')
@section('title', 'Create account | SkillVerse')
@section('content')
<div class="container py-5"><div class="sv-auth-card mx-auto">
    <h1 class="h3 fw-bold">Create your free account</h1><p class="text-secondary">Choose what inspires you and start exploring.</p>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('register.store') }}">@csrf
        <div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="name" value="{{ old('name') }}" required maxlength="120"></div>
        <div class="mb-3"><label class="form-label">Email address</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required></div>
        <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required minlength="8"></div>
        <div class="mb-3"><label class="form-label">Confirm password</label><input class="form-control" type="password" name="password_confirmation" required></div>
        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="terms" value="1" id="terms" required><label class="form-check-label" for="terms">I agree to the Terms &amp; Privacy Policy.</label></div>
        <button class="btn btn-sv-primary w-100">Create account</button>
    </form>
    <p class="text-center mt-4 mb-0">Already registered? <a href="{{ route('login') }}">Log in</a></p>
</div></div>
@endsection
