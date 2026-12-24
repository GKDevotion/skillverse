@extends('layouts.public')

@section('title', 'SkillVerse – Learn, Explore & Grow')
@section('meta_description', 'Discover skills, take on challenges, join live events and grow at your own pace.')

@section('content')
<section class="sv-hero">
    <div class="container py-5 py-lg-6">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="sv-eyebrow">YOUR WORLD OF LEARNING</span>
                <h1 class="sv-hero-title mt-3">Explore what inspires you.<br><span>Grow at your own pace.</span></h1>
                <p class="sv-hero-copy mt-4">Discover practical knowledge, build new skills, take on daily challenges and connect through live experiences — all in one place.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ url('/register') }}" class="btn btn-sv-primary btn-lg">Start exploring <span aria-hidden="true">→</span></a>
                    <a href="{{ url('/explore') }}" class="btn btn-sv-outline btn-lg">Explore categories</a>
                </div>
                <div class="sv-proof mt-4"><span class="sv-proof-dot"></span> Learn freely. Choose your interests. Keep growing.</div>
            </div>
            <div class="col-lg-5">
                <div class="sv-hero-panel">
                    <div class="d-flex justify-content-between align-items-center mb-4"><span class="fw-bold">Your next discovery</span><span class="sv-live-pill">EXPLORE</span></div>
                    <div class="sv-discovery-card mb-3"><span class="sv-discovery-icon">⌘</span><div><strong>Technology</strong><small>Build skills for tomorrow</small></div><span class="ms-auto">↗</span></div>
                    <div class="sv-discovery-card mb-3"><span class="sv-discovery-icon peach">✳</span><div><strong>Creative Design</strong><small>Turn ideas into experiences</small></div><span class="ms-auto">↗</span></div>
                    <div class="sv-discovery-card"><span class="sv-discovery-icon blue">◎</span><div><strong>Daily Challenges</strong><small>Learn something every day</small></div><span class="ms-auto">↗</span></div>
                    <div class="sv-panel-foot mt-4">A flexible space for curiosity and progress.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="text-center mb-4">
        <span class="sv-eyebrow">FIND YOUR DIRECTION</span>
        <h2 class="sv-section-title mt-2">One platform. Many possibilities.</h2>
        <p class="text-secondary">Choose one interest or combine several. Your journey is yours to shape.</p>
    </div>
    <div class="row g-3">
        @php
            $categories = [
                ['Technology','Build, code and understand the digital world.','⌘'],
                ['Business','Explore ideas, strategy and entrepreneurship.','▦'],
                ['Design','Create meaningful visual experiences.','✳'],
                ['Languages','Communicate with confidence.','文'],
                ['General Knowledge','Discover more about the world.','◎'],
                ['Career & Jobs','Prepare for your next opportunity.','↗'],
                ['Digital Marketing','Learn how brands grow online.','◉'],
                ['Science','Question, experiment and discover.','⚛'],
                ['Personal Development','Build habits and grow with purpose.','✦'],
                ['Entertainment','Play, solve and challenge your mind.','◇'],
                ['Daily Challenges','Make progress in small daily steps.','✓'],
                ['Live Events','Learn and connect in real time.','◷'],
            ];
        @endphp
        @foreach($categories as $index => $category)
            <div class="col-6 col-md-4 col-lg-3">
                <a class="sv-category-card" href="{{ url('/explore') }}">
                    <span class="sv-category-icon sv-icon-{{ $index % 4 }}">{{ $category[2] }}</span>
                    <strong>{{ $category[0] }}</strong>
                    <small>{{ $category[1] }}</small>
                    <span class="sv-card-arrow">↗</span>
                </a>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4"><a href="{{ url('/explore') }}" class="btn btn-sv-outline">Explore all categories</a></div>
</section>

<section class="sv-feature-band py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4"><div class="sv-feature"><span>01</span><h3>Learn your way</h3><p>Explore topics, lessons and practical resources at a pace that works for you.</p></div></div>
            <div class="col-md-4"><div class="sv-feature"><span>02</span><h3>Put skills into action</h3><p>Test your knowledge with quizzes, projects and engaging daily challenges.</p></div></div>
            <div class="col-md-4"><div class="sv-feature"><span>03</span><h3>Grow together</h3><p>Join live sessions and conversations with a community of curious learners.</p></div></div>
        </div>
    </div>
</section>
<section class="container py-5 text-center">
    <span class="sv-eyebrow">READY WHEN YOU ARE</span>
    <h2 class="sv-section-title mt-2">Your next step starts with curiosity.</h2>
    <p class="text-secondary">Create your free account and choose what you want to explore.</p>
    <a href="{{ url('/register') }}" class="btn btn-sv-primary btn-lg mt-2">Join SkillVerse</a>
</section>
@endsection
