@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h3 class="mb-3">Retention Review Reminders</h3>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention-review-reminders.store') }}" class="row g-2">
            @csrf
            <div class="col-md-2"><input class="form-control" type="number" min="1" name="archive_id" placeholder="Archive ID" required></div>
            <div class="col-md-3"><input class="form-control" type="date" name="due_on" required></div>
            <div class="col-md-3"><select class="form-select" name="reminder_type"><option value="review_due">Review due</option><option value="expiry_approaching">Expiry approaching</option><option value="manual">Manual</option></select></div>
            <div class="col-md-3"><input class="form-control" name="note" placeholder="Optional note"></div>
            <div class="col-md-1"><button class="btn btn-primary">Add</button></div>
        </form>
    </div></div>
    <div class="table-responsive"><table class="table table-bordered">
        <thead><tr><th>Archive</th><th>Type</th><th>Due</th><th>Status</th><th>Note</th><th>Update</th></tr></thead>
        <tbody>
        @forelse($reminders as $reminder)
            <tr><td>{{ $reminder->archive_id }}</td><td>{{ str_replace('_',' ',ucfirst($reminder->reminder_type)) }}</td><td>{{ $reminder->due_on?->format('d M Y') }}</td><td>{{ ucfirst($reminder->status) }}</td><td>{{ $reminder->note }}</td>
            <td><form method="POST" action="{{ route('focus-zone.retention-review-reminders.status',$reminder) }}" class="d-flex gap-2">@csrf @method('PATCH')
                <select class="form-select form-select-sm" name="status"><option value="pending" @selected($reminder->status==='pending')>Pending</option><option value="completed" @selected($reminder->status==='completed')>Completed</option><option value="dismissed" @selected($reminder->status==='dismissed')>Dismissed</option></select>
                <button class="btn btn-sm btn-outline-primary">Save</button>
            </form></td></tr>
        @empty<tr><td colspan="6" class="text-center">No reminders recorded.</td></tr>@endforelse
        </tbody></table></div>
    {{ $reminders->links() }}
</div>
@endsection
