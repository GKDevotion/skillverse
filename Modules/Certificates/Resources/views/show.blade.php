@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="card mx-auto" style="max-width:900px">
        <div class="card-body text-center p-5">
            <p class="text-uppercase text-muted">SkillVerse Certificate of Completion</p>
            <h1 class="display-5">Certificate</h1>
            <p class="mt-4">This certifies that</p>
            <h2>{{ $certificate->user?->name }}</h2>
            <p>has successfully completed</p>
            <h3>{{ $certificate->course_title }}</h3>
            <p class="text-muted mt-4">Issued {{ $certificate->issued_at->format('d F Y') }}</p>
            <p>Certificate No: {{ $certificate->certificate_number }}</p>
            <a href="{{ route('certificates.verify', $certificate->verification_code) }}">Verify certificate</a>
            <div class="mt-4"><button class="btn btn-primary" onclick="window.print()">Print certificate</button></div>
        </div>
    </div>
</div>
<style>@media print { nav, header, footer, .btn { display:none!important } body { background:#fff!important } .card { border:2px solid #333!important } }</style>
@endsection
