@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1">Retention Review Action Items</h3>
            <p class="text-muted mb-0">Track follow-up work arising from completed retention reviews.</p>
        </div>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif

    <div class="card mb-4">
        <div class="card-header">Add action item</div>
        <div class="card-body">
            <form method="POST" action="{{ route('focus-zone-retention-review-actions.store') }}" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label">Archive ID</label>
                    <select name="archive_id" class="form-select" required>
                        <option value="">Select archive</option>
                        @foreach($archives as $archive)<option value="{{ $archive->id }}">Archive #{{ $archive->id }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Action title</label>
                    <input name="action_title" class="form-control" maxlength="180" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Due date</label>
                    <input type="date" name="due_on" class="form-control">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100">Add action</button>
                </div>
                <div class="col-12">
                    <label class="form-label">Details</label>
                    <textarea name="details" class="form-control" rows="2"></textarea>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Action</th><th>Archive</th><th>Due</th><th>Status</th><th style="min-width:270px">Update</th></tr></thead>
                <tbody>
                @forelse($actions as $action)
                    <tr>
                        <td><strong>{{ $action->action_title }}</strong><div class="small text-muted">{{ $action->details }}</div></td>
                        <td>#{{ $action->archive_id }}</td>
                        <td>{{ optional($action->due_on)->format('d M Y') ?? '—' }}</td>
                        <td><span class="badge bg-{{ $action->status === 'completed' ? 'success' : ($action->status === 'cancelled' ? 'secondary' : 'warning') }}">{{ ucfirst($action->status) }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('focus-zone-retention-review-actions.update', $action) }}" class="d-flex gap-2">
                                @csrf @method('PUT')
                                <input name="action_title" value="{{ $action->action_title }}" class="form-control form-control-sm" required>
                                <input type="hidden" name="details" value="{{ $action->details }}">
                                <input type="hidden" name="due_on" value="{{ optional($action->due_on)->format('Y-m-d') }}">
                                <select name="status" class="form-select form-select-sm">
                                    @foreach(['pending','completed','cancelled'] as $status)<option value="{{ $status }}" @selected($action->status === $status)>{{ ucfirst($status) }}</option>@endforeach
                                </select>
                                <button class="btn btn-sm btn-outline-primary">Save</button>
                            </form>
                            <form method="POST" action="{{ route('focus-zone-retention-review-actions.destroy', $action) }}" class="mt-1" onsubmit="return confirm('Remove this action item?')">
                                @csrf @method('DELETE')<button class="btn btn-sm btn-link text-danger p-0">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No action items recorded yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $actions->links() }}</div>
    </div>
</div>
@endsection
