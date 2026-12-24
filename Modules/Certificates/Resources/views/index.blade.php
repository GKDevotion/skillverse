@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">My certificates</h1>
    <div class="list-group">
        @forelse($certificates as $certificate)
            <a class="list-group-item list-group-item-action" href="{{ route('certificates.show', $certificate) }}">
                <strong>{{ $certificate->course_title }}</strong>
                <span class="d-block small text-muted">{{ $certificate->certificate_number }} · {{ $certificate->issued_at->format('d M Y') }}</span>
            </a>
        @empty
            <div class="list-group-item">Certificates you earn will appear here.</div>
        @endforelse
    </div>
    <div class="mt-3">{{ $certificates->links() }}</div>
</div>
@endsection
