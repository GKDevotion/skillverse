@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="mb-1">Governance Data Classification Register</h3>
            <p class="text-muted mb-0">Manage your data classification records.</p>
        </div>
        <a href="{{ route('governance-data-classifications.create') }}" class="btn btn-primary">Add New</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Title</th><th>Reference</th><th>Status</th><th>Due date</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse($records as $record)
                    <tr>
                        <td>{{ $record->title }}</td>
                        <td>{{ $record->reference_code ?: '—' }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($record->status)) }}</td>
                        <td>{{ optional($record->due_date)->format('d M Y') ?: '—' }}</td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('governance-data-classifications.edit', $record) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('governance-data-classifications.destroy', $record) }}" onsubmit="return confirm('Delete this record?')">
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
