@extends('layouts.public')
@section('title',$category->name.' | SkillVerse')
@section('content')
<section class="sv-catalog-hero py-5"><div class="container"><a href="{{ route('public.explore') }}" class="small text-decoration-none">← All categories</a><div class="mt-4 sv-category-icon">{{ $category->icon ?: '✦' }}</div><h1 class="sv-section-title mt-2">{{ $category->name }}</h1><p class="text-secondary col-lg-8">{{ $category->description ?: $category->short_description }}</p>@auth<a class="btn btn-sv-primary mt-2" href="{{ route('student.interests.edit') }}">Manage my interests</a>@else<a class="btn btn-sv-primary mt-2" href="{{ route('register') }}">Join and explore</a>@endauth</div></section>
<section class="container py-5">
@if($category->subcategories->isNotEmpty())<h2 class="h4 fw-bold mb-3">Explore topics</h2><div class="row g-3 mb-5">@foreach($category->subcategories as $item)<div class="col-md-4"><div class="sv-topic-card"><strong>{{ $item->name }}</strong><p class="text-secondary small mb-0">{{ $item->short_description }}</p></div></div>@endforeach</div>@endif
@if($category->topics->isNotEmpty())<h2 class="h4 fw-bold mb-3">Popular learning areas</h2><div class="row g-3 mb-5">@foreach($category->topics as $item)<div class="col-md-4"><div class="sv-topic-card"><strong>{{ $item->name }}</strong><p class="text-secondary small mb-0">{{ $item->short_description }}</p></div></div>@endforeach</div>@endif
<h2 class="h4 fw-bold mb-3">Available experiences</h2><div class="row g-3">@foreach($category->modules as $item)<div class="col-6 col-md-3"><div class="sv-module-card">{{ $item->label }}</div></div>@endforeach</div>
</section>
@endsection
