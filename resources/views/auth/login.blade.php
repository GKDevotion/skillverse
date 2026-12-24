@extends('layouts.public')
@section('title', 'Log in | SkillVerse')
@section('content')
<div class="container py-5"><div class="sv-auth-card mx-auto">
    <h1 class="h3 fw-bold">Welcome back</h1><p class="text-secondary">Continue your SkillVerse journey.</p>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('login.store') }}">@csrf
        <div class="mb-3"><label class="form-label">Email address</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></div>
        <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required autocomplete="current-password"></div>
        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" value="1" id="remember"><label class="form-check-label" for="remember">Remember me</label></div>
        <button class="btn btn-sv-primary w-100">Log in</button>
    </form>
    <div class="text-center text-secondary my-3">or continue with</div>
    <div class="d-grid gap-2"><a class="btn btn-outline-secondary" href="{{ route('social.redirect','google') }}">Continue with Google</a><a class="btn btn-outline-secondary" href="{{ route('social.redirect','github') }}">Continue with GitHub</a><a class="btn btn-outline-secondary" href="{{ route('otp.login') }}">Log in with mobile OTP</a></div>
    <p class="text-center mt-4 mb-0">New here? <a href="{{ route('register') }}">Create an account</a></p>
</div></div>
@endsection
