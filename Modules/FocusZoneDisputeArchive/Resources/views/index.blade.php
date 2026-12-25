@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Archived Disputes</h1>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <div class="card"><div class="card-body">
        @forelse($archives as $archive)
            <div class="border-bottom py-3 d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <strong>Dispute #{{ $archive->dispute_id }}</strong>
                    <div class="text-muted small">Archived {{ $archive->archived_at?->format('d M Y, h:i A') }} · {{ str_replace('_', ' ', ucfirst($archive->archive_reason)) }}</div>
                    @if($archive->archive_note)<p class="mb-0 mt-1">{{ $archive->archive_note }}</p>@endif
                </div>
                <form method="POST" action="{{ route('focus-zone.dispute-archive.restore', $archive->id) }}">
                    @csrf @method('PUT')
                    <button class="btn btn-sm btn-outline-primary">Restore</button>
                </form>
            </div>
        @empty
            <p class="text-muted mb-0">No archived disputes.</p>
        @endforelse
        {{ $archives->links() }}
    </div></div>
</div>
@endsection
