@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">Content feedback</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <h2 class="h5 mt-4">Most-voted content</h2>
    <div class="table-responsive card mb-4">
        <table class="table mb-0">
            <thead><tr><th>Type</th><th>Content ID</th><th>Votes</th><th>Helpful</th></tr></thead>
            <tbody>
            @forelse($votes as $vote)
                <tr><td>{{ $vote->content_type }}</td><td>{{ $vote->content_id }}</td><td>{{ $vote->total_votes }}</td><td>{{ $vote->helpful_votes }}</td></tr>
            @empty
                <tr><td colspan="4" class="text-muted text-center">No votes submitted yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <h2 class="h5">Reported content issues</h2>
    <form method="GET" class="mb-3">
        <select name="status" class="form-select" style="max-width:220px" onchange="this.form.submit()">
            <option value="">All statuses</option>
            @foreach(['new','reviewing','resolved','dismissed'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </form>
    @forelse($comments as $item)
        <div class="card card-body mb-2">
            <div class="d-flex justify-content-between"><strong>{{ $item->content_type }} #{{ $item->content_id }} · {{ str($item->reason)->replace('_',' ')->title() }}</strong><span class="badge bg-secondary">{{ $item->status }}</span></div>
            <p class="my-2">{{ $item->comment ?: 'No additional details.' }}</p>
            <form method="POST" action="{{ route('admin.content-feedback.update', $item) }}" class="d-flex gap-2">
                @csrf @method('PATCH')
                <select name="status" class="form-select form-select-sm" style="max-width:200px">
                    @foreach(['new','reviewing','resolved','dismissed'] as $status)
                        <option value="{{ $status }}" @selected($item->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-primary">Update</button>
            </form>
        </div>
    @empty
        <p class="text-muted">No content issue reports found.</p>
    @endforelse
    {{ $comments->links() }}
</div>
@endsection
