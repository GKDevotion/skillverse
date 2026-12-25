@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h3">Focus Label Insights</h1><p class="text-muted">Compare your recorded study time across personal labels.</p>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table mb-0 align-middle"><thead><tr><th>Label</th><th>Sessions</th><th>Total minutes</th></tr></thead><tbody>
@forelse($labels as $label)<tr><td class="fw-semibold">{{ $label->name }}</td><td>{{ $label->session_count }}</td><td>{{ number_format($label->total_minutes) }}</td></tr>@empty<tr><td colspan="3" class="text-muted text-center py-4">Create labels and attach them to sessions to see insights.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection