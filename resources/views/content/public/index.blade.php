@extends('layouts.public')

@section('content')
<section class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div><p class="text-uppercase text-muted small mb-1">SkillVerse Library</p><h1 class="h2 mb-0">Explore knowledge</h1></div>
        <form method="GET" class="d-flex gap-2">
            <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Search articles">
            <button class="btn btn-primary">Search</button>
        </form>
    </div>
    <div class="row g-4">
        @forelse($items as $item)
            <div class="col-md-6 col-lg-4">
                <article class="card h-100 border-0 shadow-sm">
                    @if($item->cover_path)<img src="{{ asset('storage/'.$item->cover_path) }}" class="card-img-top" style="height:190px;object-fit:cover" alt="{{ $item->title }}">@endif
                    <div class="card-body">
                        <div class="small text-muted mb-2">{{ $item->category?->name ?? 'Learning' }} · {{ $item->reading_minutes }} min read</div>
                        <h2 class="h5"><a class="text-decoration-none" href="{{ route('content.public.show', $item->slug) }}">{{ $item->title }}</a></h2>
                        <p class="text-muted mb-0">{{ $item->excerpt }}</p>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-light border">No published content found yet.</div></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</section>
@endsection
