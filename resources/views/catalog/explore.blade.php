@extends('layouts.public')
@section('title','Explore categories | SkillVerse')
@section('content')
<section class="sv-catalog-hero py-5"><div class="container"><span class="sv-eyebrow">EXPLORE YOUR INTERESTS</span><h1 class="sv-section-title mt-2">Find something worth discovering.</h1><p class="text-secondary mb-0">Choose one category or explore several. You can change your interests whenever you like.</p></div></section>
<section class="container py-5"><div class="row g-3">
@forelse($categories as $category)<div class="col-6 col-md-4 col-lg-3"><a class="sv-category-card" href="{{ route('public.categories.show',$category->slug) }}"><span class="sv-category-icon">{{ $category->icon ?: '✦' }}</span><strong>{{ $category->name }}</strong><small>{{ $category->short_description }}</small><span class="sv-card-arrow">↗</span></a></div>
@empty<div class="col-12"><div class="alert alert-info">Categories are being prepared. Please check back soon.</div></div>@endforelse
</div></section>
@endsection
