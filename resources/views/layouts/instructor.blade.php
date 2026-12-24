@extends('layouts.portal')
@section('portal_label', 'Instructor')
@section('sidebar')
    <nav class="nav flex-column sv-side-nav">
        <a class="nav-link" href="{{ url('/instructor/dashboard') }}">Dashboard</a>
        <a class="nav-link" href="{{ url('/instructor/courses') }}">My courses</a>
        <a class="nav-link" href="{{ url('/instructor/lessons') }}">Lessons</a>
        <a class="nav-link" href="{{ url('/instructor/assignments') }}">Assignments</a>
        <a class="nav-link" href="{{ url('/instructor/live-events') }}">Live events</a>
        <a class="nav-link" href="{{ url('/instructor/analytics') }}">Analytics</a>
    </nav>
@endsection
