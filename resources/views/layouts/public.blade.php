<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('skillverse.name', 'SkillVerse'))</title>
    <meta name="description" content="@yield('meta_description', 'Learn, explore and grow with SkillVerse.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/skillverse.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<header class="sv-header sticky-top">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand sv-brand" href="{{ url('/') }}">
                <span class="sv-brand-mark">S</span>
                <span>{{ config('skillverse.name', 'SkillVerse') }}</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#svNavbar" aria-controls="svNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="svNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/explore') }}">Explore</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/courses') }}">Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/challenges') }}">Challenges</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/events') }}">Live Events</a></li>
                </ul>
                <div class="d-flex gap-2 align-items-center">
                    @auth
                        <a class="btn btn-sv-primary" href="{{ url('/student/dashboard') }}">My Dashboard</a>
                    @else
                        <a class="btn btn-sv-quiet" href="{{ url('/login') }}">Log in</a>
                        <a class="btn btn-sv-primary" href="{{ url('/register') }}">Get started</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>

<main>
    @yield('content')
</main>

<footer class="sv-footer">
    <div class="container py-4 d-flex flex-column flex-md-row justify-content-between gap-2">
        <div><strong>{{ config('skillverse.name', 'SkillVerse') }}</strong><div class="small text-secondary">Learn, Explore &amp; Grow</div></div>
        <div class="small text-secondary">© {{ date('Y') }} SkillVerse. All rights reserved.</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/skillverse.js') }}"></script>
@stack('scripts')
</body>
</html>
