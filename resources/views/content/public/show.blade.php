@extends('layouts.public')

@section('content')
<article class="container py-5" style="max-width:900px">
    <a href="{{ route('content.public.index') }}" class="small text-decoration-none">← All articles</a>
    <div class="mt-3 text-muted small">{{ $item->category?->name ?? 'Learning' }} · {{ $item->reading_minutes }} min read</div>
    <h1 class="display-6 fw-semibold mt-2">{{ $item->title }}</h1>
    @if($item->excerpt)<p class="lead text-muted">{{ $item->excerpt }}</p>@endif
    @if($item->cover_path)<img src="{{ asset('storage/'.$item->cover_path) }}" class="img-fluid rounded-3 my-4" alt="{{ $item->title }}">@endif
    <div class="content-body">{!! nl2br(e($item->body)) !!}</div>
    <p class="text-muted small mt-5">By {{ $item->author?->name }} · {{ $item->published_at?->format('M d, Y') }}</p>
</article>
@endsection
