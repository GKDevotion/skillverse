<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | {{ config('skillverse.name', 'SkillVerse') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/skillverse.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="sv-portal">
<div class="sv-portal-topbar">
    <div class="container-fluid px-4 py-3 d-flex justify-content-between align-items-center">
        <a class="sv-brand text-decoration-none" href="{{ url('/') }}"><span class="sv-brand-mark">S</span>{{ config('skillverse.name', 'SkillVerse') }}</a>
        <div class="d-flex align-items-center gap-3">
            <span class="small text-secondary">{{ auth()->user()->name ?? 'Guest' }}</span>
            <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary">View website</a>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="row">
        <aside class="col-lg-2 sv-sidebar p-3">
            <div class="small text-uppercase fw-bold text-secondary mb-3">@yield('portal_label', 'Workspace')</div>
            @yield('sidebar')
        </aside>
        <section class="col-lg-10 p-4 p-xl-5">
            <div class="mb-4">
                <h1 class="h3 fw-bold mb-1">@yield('page_heading', 'Dashboard')</h1>
                <p class="text-secondary mb-0">@yield('page_description', 'Your SkillVerse workspace')</p>
            </div>
            @yield('content')
        </section>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/skillverse.js') }}"></script>
@stack('scripts')
</body>
</html>
