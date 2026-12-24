@extends('layouts.public')
@section('content')
<section class="container py-5">
    <h1 class="h2 mb-3">Search SkillVerse</h1>
    <form method="GET" action="{{ route('search.index') }}" class="row g-2 mb-4">
        <div class="col-md-7"><input class="form-control form-control-lg" name="q" value="{{ $term }}" placeholder="Search courses and articles..." maxlength="100"></div>
        <div class="col-md-3"><select class="form-select form-select-lg" name="type"><option value="all" @selected($type==='all')>All content</option><option value="courses" @selected($type==='courses')>Courses</option><option value="articles" @selected($type==='articles')>Articles</option></select></div>
        <div class="col-md-2"><button class="btn btn-primary btn-lg w-100">Search</button></div>
    </form>
    @if($term !== '')
        <h2 class="h4">Courses</h2><div class="row g-3 mb-4">
            @forelse($courses as $course)<div class="col-md-6"><div class="card card-body h-100"><h3 class="h5">{{ $course->title }}</h3><p class="text-muted">{{ $course->summary ?? '' }}</p>@if(isset($course->slug))<a href="{{ route('courses.show', $course->slug) }}">View course</a>@endif</div></div>
            @empty<div class="col-12"><p class="text-muted">No matching courses.</p></div>@endforelse
        </div>
        <h2 class="h4">Articles</h2><div class="row g-3">
            @forelse($articles as $article)<div class="col-md-6"><div class="card card-body h-100"><h3 class="h5">{{ $article->title }}</h3><p class="text-muted">{{ $article->excerpt ?? '' }}</p>@if(isset($article->slug))<a href="{{ route('articles.show', $article->slug) }}">Read article</a>@endif</div></div>
            @empty<div class="col-12"><p class="text-muted">No matching articles.</p></div>@endforelse
        </div>
    @else
        <p class="text-muted">Enter a keyword to search published learning content.</p>
    @endif
</section>
@endsection
