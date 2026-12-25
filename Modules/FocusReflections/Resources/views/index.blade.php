@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Focus Reflections</h1>
    <p class="text-muted mb-4">Review how focused each study session felt.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @forelse($reflections as $item)
        <div class="card border-0 shadow-sm mb-3"><div class="card-body">
            <div class="d-flex justify-content-between flex-wrap gap-2"><strong>{{ $item->created_at?->format('d M Y, h:i A') }}</strong><span class="badge bg-light text-dark">Focus {{ $item->focus_rating }}/5</span></div>
            <div class="small text-muted mt-1">{{ $item->mood ? ucfirst($item->mood) : 'Mood not recorded' }} · Session #{{ $item->study_focus_session_id }}</div>
            @if($item->reflection)<p class="mb-0 mt-2">{{ $item->reflection }}</p>@endif
        </div></div>
    @empty <p class="text-muted">No reflections saved yet. You can add one after logging a focus session.</p> @endforelse
    {{ $reflections->links() }}
</div>
@endsection
