@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h3 mb-0">Environment Check History</h1><a href="{{ route('focus-environment.index') }}" class="btn btn-outline-secondary btn-sm">Back to checklist</a></div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        @forelse($checks as $check)
            <div class="border-bottom py-3">
                <div class="d-flex justify-content-between"><strong>{{ $check->checked_on->format('d M Y') }}</strong><span>{{ $check->items_checked }} / {{ $check->items_total }} checked</span></div>
                @if($check->note)<p class="text-muted mb-0 mt-1">{{ $check->note }}</p>@endif
            </div>
        @empty<p class="text-muted mb-0">No environment checks saved yet.</p>@endforelse
        <div class="mt-3">{{ $checks->links() }}</div>
    </div></div>
</div>
@endsection
