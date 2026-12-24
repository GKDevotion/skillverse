@extends('layouts.public')
@section('title', 'Mobile OTP login | SkillVerse')
@section('content')
<div class="container py-5"><div class="sv-auth-card mx-auto">
    <h1 class="h3 fw-bold">Log in with mobile</h1><p class="text-secondary">Use the phone number linked to your account.</p>
    @if(session('otp_sent'))<div class="alert alert-success">{{ session('otp_sent') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('otp.send') }}" class="mb-4">@csrf
        <label class="form-label">Phone number with country code</label><input class="form-control mb-3" name="phone" placeholder="+919876543210" required>
        <button class="btn btn-sv-primary w-100">Send verification code</button>
    </form>
    <hr><form method="POST" action="{{ route('otp.verify') }}">@csrf
        <label class="form-label">Phone number</label><input class="form-control mb-3" name="phone" required>
        <label class="form-label">6-digit verification code</label><input class="form-control mb-3" name="otp" inputmode="numeric" maxlength="6" required>
        <button class="btn btn-outline-primary w-100">Verify &amp; log in</button>
    </form>
</div></div>
@endsection
