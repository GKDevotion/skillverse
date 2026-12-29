@extends('layouts.app')
@section('content')
<div class="container py-4"><div class="d-flex justify-content-between mb-3"><h1 class="h3">Learning Support Effectiveness Assessments</h1><a class="btn btn-primary" href="{{ route('sv.p564.create') }}">Add record</a></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Title</th><th>Reference</th><th>Status</th><th>Due date</th><th>Actions</th></tr></thead><tbody>
@forelse($records as $record)<tr><td>{{ $record->title }}</td><td>{{ $record->reference ?: '—' }}</td><td>{{ str_replace('_',' ',$record->status) }}</td><td>{{ optional($record->due_date)->format('d M Y') ?: '—' }}</td><td><a href="{{ route('sv.p564.show',$record) }}">View</a> | <a href="{{ route('sv.p564.edit',$record) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('sv.p564.destroy',$record) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-link text-danger">Delete</button></form></td></tr>
@empty<tr><td colspan="5">No records found.</td></tr>@endforelse</tbody></table></div><div class="card-body">{{ $records->links() }}</div></div></div>
@endsection
