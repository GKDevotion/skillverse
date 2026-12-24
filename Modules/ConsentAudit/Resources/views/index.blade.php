@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">Consent audit log</h1>
    <p class="text-muted">Account consent events recorded by the Batch 23 privacy preference workflow. Guest browser-only choices are not included.</p>
    <form method="GET" class="row g-2 mb-3">
        <div class="col-sm-3"><input class="form-control" type="number" min="1" name="user_id" value="{{ request('user_id') }}" placeholder="Account ID"></div>
        <div class="col-sm-3">
            <select class="form-select" name="purpose">
                <option value="">All purposes</option>
                @foreach(['analytics', 'advertising', 'personalization'] as $purpose)
                    <option value="{{ $purpose }}" @selected(request('purpose') === $purpose)>{{ ucfirst($purpose) }} allowed</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-outline-primary">Filter</button></div>
    </form>
    <div class="table-responsive card">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Recorded</th><th>Account</th><th>Analytics</th><th>Advertising</th><th>Personalization</th><th>Source</th><th>Version</th></tr></thead>
            <tbody>
            @forelse($events as $event)
                <tr>
                    <td>{{ optional($event->consented_at)->format('d M Y H:i') ?? $event->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $event->user_id ?? 'Guest' }}</td>
                    <td>{{ $event->analytics ? 'Yes' : 'No' }}</td>
                    <td>{{ $event->advertising ? 'Yes' : 'No' }}</td>
                    <td>{{ $event->personalization ? 'Yes' : 'No' }}</td>
                    <td>{{ $event->source }}</td>
                    <td>{{ $event->consent_version }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No consent events found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $events->links() }}</div>
</div>
@endsection
