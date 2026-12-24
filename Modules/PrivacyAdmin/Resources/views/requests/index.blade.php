@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">Privacy request review</h1>
    <p class="text-muted">Review submitted requests and record the outcome after completing the required identity and policy checks.</p>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-sm-4">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach(['submitted', 'in_review', 'completed', 'rejected'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ str($status)->replace('_', ' ')->title() }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-outline-primary">Filter</button></div>
    </form>

    @forelse($requests as $item)
        <div class="card card-body mb-3">
            <div class="d-flex flex-wrap justify-content-between gap-2">
                <strong>Request #{{ $item->id }} — {{ str($item->request_type)->replace('_', ' ')->title() }}</strong>
                <span class="badge bg-secondary">{{ str($item->status)->replace('_', ' ')->title() }}</span>
            </div>
            <div class="small text-muted">Account ID: {{ $item->user_id }} · Submitted {{ $item->created_at->format('d M Y H:i') }}</div>
            @if($item->details)<p class="mt-2 mb-2">{{ $item->details }}</p>@endif
            <form method="POST" action="{{ route('admin.privacy-requests.update', $item) }}" class="row g-2">
                @csrf @method('PATCH')
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        @foreach(['submitted', 'in_review', 'completed', 'rejected'] as $status)
                            <option value="{{ $status }}" @selected($item->status === $status)>{{ str($status)->replace('_', ' ')->title() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-7">
                    <label class="form-label">Response / internal outcome note</label>
                    <textarea name="admin_response" class="form-control" rows="2" maxlength="5000">{{ $item->admin_response }}</textarea>
                </div>
                <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Update</button></div>
            </form>
        </div>
    @empty
        <div class="alert alert-light">No privacy requests found.</div>
    @endforelse
    {{ $requests->links() }}
</div>
@endsection
