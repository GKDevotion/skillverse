@extends('layouts.student')
@section('title', 'Student Dashboard')
@section('page_heading', 'Welcome to your learning space')
@section('page_description', 'Your SkillVerse journey starts here. Choose your interests in the next setup step.')
@section('content')
<div class="row g-3">
    <div class="col-md-8"><div class="card border-0 shadow-sm rounded-4 p-4"><h2 class="h5 fw-bold">Make today a learning day</h2><p class="text-secondary mb-3">Your personalized category selection and learning activity will appear here once the Category Engine is installed.</p><a href="{{ url('/explore') }}" class="btn btn-sv-primary align-self-start">Explore SkillVerse</a></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm rounded-4 p-4"><div class="text-secondary small">ACCOUNT</div><div class="fw-bold mt-2">{{ auth()->user()->name }}</div><div class="text-secondary small">{{ auth()->user()->email }}</div></div></div>
</div>
@endsection
