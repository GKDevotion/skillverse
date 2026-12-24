@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width:850px">
    <h1 class="h3">Privacy requests</h1>
    <p class="text-muted">Submit a request about your personal information or consent choices. Submission does not automatically delete or export data.</p>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <form method="POST" action="{{ route('privacy.requests.store') }}" class="card card-body mb-4">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="request_type">Request type</label>
            <select class="form-select" id="request_type" name="request_type" required>
                <option value="">Choose a request</option>
                <option value="access">Access my information</option>
                <option value="correction">Correct my information</option>
                <option value="deletion">Request deletion</option>
                <option value="withdraw_consent">Withdraw consent</option>
                <option value="other">Other privacy question</option>
            </select>
            @error('request_type') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="details">Details (optional)</label>
            <textarea class="form-control" id="details" name="details" rows="3" maxlength="2000">{{ old('details') }}</textarea>
            @error('details') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-primary align-self-start">Submit request</button>
    </form>

    <h2 class="h5">Your submitted requests</h2>
    @forelse($requests as $item)
        <div class="card card-body mb-2">
            <div class="d-flex justify-content-between gap-2">
                <strong>{{ str($item->request_type)->replace('_', ' ')->title() }}</strong>
                <span class="badge bg-secondary">{{ str($item->status)->title() }}</span>
            </div>
            <div class="small text-muted">{{ $item->created_at->format('d M Y, H:i') }}</div>
            @if($item->details)<p class="mb-0 mt-2">{{ $item->details }}</p>@endif
            @if($item->admin_response)<div class="alert alert-light mt-2 mb-0">{{ $item->admin_response }}</div>@endif
        </div>
    @empty
        <p class="text-muted">You have not submitted any requests.</p>
    @endforelse
    {{ $requests->links() }}
</div>
@endsection
