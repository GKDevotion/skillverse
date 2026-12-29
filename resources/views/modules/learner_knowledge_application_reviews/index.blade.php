@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Learner Knowledge Application Reviews</h1>
            <p class="text-muted mb-0">Reviews how learners apply acquired knowledge in practical learning situations.</p>
        </div>
        <a href="{{ route('sv.p536.create') }}" class="btn btn-primary">Add record</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Title</th><th>Reference</th><th>Status</th><th>Due date</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse($records as $record)
                    <tr>
                        <td>{{ $record->title }}</td>
                        <td>{{ $record->reference ?: '—' }}</td>
                        <td><span class="badge bg-secondary">{{ str_replace('_', ' ', $record->status) }}</span></td>
                        <td>{{ optional($record->due_date)->format('d M Y') ?: '—' }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('sv.p536.show', $record) }}">View</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('sv.p536.edit', $record) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('sv.p536.destroy', $record) }}" onsubmit="return confirm('Delete this record?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No records found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $records->links() }}</div>
    </div>
</div>
@endsection
