@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-1">Retention Action Reminders</h3>
    <p class="text-muted">Schedule and manage in-app reminder records for pending action items.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone-retention-action-reminders.store') }}" class="row g-3">
            @csrf
            <div class="col-md-5"><label class="form-label">Pending action</label>
                <select name="action_id" class="form-select" required><option value="">Select action</option>
                    @foreach($actions as $action)<option value="{{ $action->id }}">{{ $action->action_title }} (Action #{{ $action->id }})</option>@endforeach
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Reminder date and time</label><input type="datetime-local" name="scheduled_for" class="form-control" required></div>
            <div class="col-md-3 d-flex align-items-end"><button class="btn btn-primary w-100">Schedule reminder</button></div>
            <div class="col-12"><label class="form-label">Note (optional)</label><textarea name="message" class="form-control" rows="2"></textarea></div>
        </form>
    </div></div>

    <div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Action</th><th>Scheduled for</th><th>Status</th><th>Note</th><th></th></tr></thead><tbody>
        @forelse($reminders as $reminder)
            <tr><td>{{ optional($reminder->action)->action_title ?? 'Action unavailable' }}</td>
                <td>{{ $reminder->scheduled_for?->format('d M Y, h:i A') }}</td>
                <td>{{ ucfirst($reminder->status) }}</td><td>{{ $reminder->message }}</td>
                <td>@if($reminder->status === 'scheduled')
                    <form method="POST" action="{{ route('focus-zone-retention-action-reminders.cancel', $reminder) }}">@csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-danger">Cancel</button></form>
                @endif</td></tr>
        @empty<tr><td colspan="5" class="text-center text-muted py-4">No reminders scheduled.</td></tr>@endforelse
        </tbody></table></div><div class="card-body">{{ $reminders->links() }}</div></div>
    <div class="small text-muted mt-3">Reminder records are not dispatched automatically in this package. They do not send email, SMS, or push notifications.</div>
</div>
@endsection
