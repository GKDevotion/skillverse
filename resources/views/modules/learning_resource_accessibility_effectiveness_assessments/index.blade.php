@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Learning Resource Accessibility Effectiveness Assessments</h1>
        <a href="{{ route('sv.p678.create') }}" class="btn btn-primary">Add record</a>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead><tr><th>Title</th><th>Status</th><th>Review date</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse($records as $record)
                    <tr>
                        <td>{{ $record->title }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $record->status)) }}</td>
                        <td>{{ optional($record->review_date)->format('d M Y') ?? '—' }}</td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('sv.p678.show', $record) }}">View</a>
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('sv.p678.edit', $record) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('sv.p678.destroy', $record) }}" onsubmit="return confirm('Delete this record?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4">No records found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
