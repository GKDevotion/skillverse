@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width:900px">
    <h1 class="h3">Consent history</h1>
    <p class="text-muted">Review the privacy choices saved to your SkillVerse account. Browser-only guest choices are not listed here.</p>
    <div class="table-responsive card">
        <table class="table table-striped mb-0 align-middle">
            <thead><tr><th>Date</th><th>Source</th><th>Analytics</th><th>Advertising</th><th>Personalization</th><th>Version</th></tr></thead>
            <tbody>
            @forelse($events as $event)
                <tr>
                    <td>{{ optional($event->consented_at)->format('d M Y, H:i') ?? $event->created_at->format('d M Y, H:i') }}</td>
                    <td>{{ str($event->source)->replace('_', ' ')->title() }}</td>
                    <td>{{ $event->analytics ? 'Allowed' : 'Off' }}</td>
                    <td>{{ $event->advertising ? 'Allowed' : 'Off' }}</td>
                    <td>{{ $event->personalization ? 'Allowed' : 'Off' }}</td>
                    <td>{{ $event->consent_version }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No account consent history yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $events->links() }}</div>
    <a class="btn btn-outline-primary mt-2" href="{{ route('privacy.preferences') }}">Update preferences</a>
</div>
@endsection
