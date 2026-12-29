@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Learning Resource Accessibility Assessments</h1>
            <p class="text-muted mb-0">Manage your learning resource accessibility assessments.</p>
        </div>
        <a href="{{ route('sv.p588.create') }}" class="btn btn-primary">Add record</a>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Title</th><th>Status</th><th>Review date</th><th>Due date</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse($records as $record)
                    <tr>
                        <td>{{ $record->title }}<div class="small text-muted">{{ $record->reference_code }}</div></td>
                        <td><span class="badge bg-secondary">{{ str_replace('_', ' ', $record->status) }}</span></td>
                        <td>{{ optional($record->review_date)->format('d M Y') ?? '—' }}</td>
                        <td>{{ optional($record->due_date)->format('d M Y') ?? '—' }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('sv.p588.edit', $record) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('sv.p588.destroy', $record) }}" onsubmit="return confirm('Delete this record?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No records found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
