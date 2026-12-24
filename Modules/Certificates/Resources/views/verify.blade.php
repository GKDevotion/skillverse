@extends('layouts.public')
@section('content')
<div class="container py-5">
    <h1 class="h3">Certificate verification</h1>
    @if($certificate)
        <div class="alert alert-success">Valid certificate</div>
        <p><strong>Learner:</strong> {{ $certificate->user?->name }}</p>
        <p><strong>Course:</strong> {{ $certificate->course_title }}</p>
        <p><strong>Certificate number:</strong> {{ $certificate->certificate_number }}</p>
        <p><strong>Issued:</strong> {{ $certificate->issued_at->format('d M Y') }}</p>
    @else
        <div class="alert alert-danger">No certificate was found for this verification code.</div>
    @endif
</div>
@endsection
