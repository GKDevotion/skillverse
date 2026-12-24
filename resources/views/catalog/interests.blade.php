@extends('layouts.public')
@section('title','My interests | SkillVerse')
@section('content')
<section class="container py-5"><div class="mx-auto" style="max-width:900px"><span class="sv-eyebrow">PERSONALIZE YOUR EXPERIENCE</span><h1 class="sv-section-title mt-2">What would you like to explore?</h1><p class="text-secondary">Select as many categories as you like. Choose a starting level for each one.</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('student.interests.update') }}">@csrf @method('PUT')<div class="row g-3">
@foreach($categories as $category)<div class="col-md-6"><label class="sv-interest-option w-100"><div class="d-flex align-items-start gap-3"><input class="form-check-input mt-1" type="checkbox" name="categories[]" value="{{ $category->id }}" @checked(in_array($category->id,old('categories',$selected)))><div class="flex-grow-1"><div class="fw-bold">{{ $category->name }}</div><div class="text-secondary small">{{ $category->short_description }}</div><select class="form-select form-select-sm mt-2" name="levels[{{ $category->id }}]"><option value="beginner">Beginner</option><option value="intermediate">Intermediate</option><option value="advanced">Advanced</option><option value="professional">Professional</option></select></div></div></label></div>@endforeach
</div><button class="btn btn-sv-primary mt-4">Save my interests</button></form></div></section>
@endsection
