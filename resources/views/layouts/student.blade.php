@extends('layouts.portal')
@section('portal_label', 'Student')
@section('sidebar')
    <nav class="nav flex-column sv-side-nav">
        <a class="nav-link" href="{{ url('/student/dashboard') }}">Dashboard</a>
        <a class="nav-link" href="{{ url('/student/interests') }}">My interests</a>
        <a class="nav-link" href="{{ url('/student/my-learning') }}">My learning</a>
        <a class="nav-link" href="{{ url('/student/challenges') }}">Challenges</a>
        <a class="nav-link" href="{{ url('/student/events') }}">Live events</a>
        <a class="nav-link" href="{{ url('/student/achievements') }}">Achievements</a>
        <a class="nav-link" href="{{ url('/student/profile') }}">My profile</a>
    </nav>
@endsection
