@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Instructor applications</h1>
    @if(session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
    <div class="table-responsive"><table class="table table-striped align-middle">
        <thead><tr><th>User</th><th>Profile</th><th>Status</th><th>Review</th></tr></thead>
        <tbody>
        @forelse($applications as $item)
            <tr>
                <td>{{ $item->user?->name }}<br><small>{{ $item->user?->email }}</small></td>
                <td>{{ $item->public_name }}<br><small>{{ $item->headline }}</small></td>
                <td>{{ ucfirst($item->status) }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.instructors.review', $item) }}" class="d-flex flex-column gap-2">
                        @csrf @method('PATCH')
                        <select name="status" class="form-select form-select-sm">
                            <option value="approved">Approve</option><option value="rejected">Reject</option>
                        </select>
                        <input name="admin_notes" class="form-control form-control-sm" placeholder="Optional feedback">
                        <button class="btn btn-sm btn-primary">Save review</button>
                    </form>
                </td>
            </tr>
        @empty <tr><td colspan="4">No applications found.</td></tr> @endforelse
        </tbody>
    </table></div>
    {{ $applications->links() }}
</div>
@endsection
