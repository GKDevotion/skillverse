@extends('layouts.portal')
@section('portal_label', 'Administration')
@section('sidebar')
    <nav class="nav flex-column sv-side-nav">
        <a class="nav-link" href="{{ url('/admin/dashboard') }}">Dashboard</a>
        <a class="nav-link" href="{{ url('/admin/users') }}">Users</a>
        <a class="nav-link" href="{{ url('/admin/categories') }}">Categories</a>
        <a class="nav-link" href="{{ url('/admin/content') }}">Content</a>
        <a class="nav-link" href="{{ url('/admin/courses') }}">Courses</a>
        <a class="nav-link" href="{{ url('/admin/events') }}">Events</a>
        <a class="nav-link" href="{{ url('/admin/advertisers') }}">Advertising</a>
        <a class="nav-link" href="{{ url('/admin/reports') }}">Reports</a>
        <a class="nav-link" href="{{ url('/admin/settings') }}">Settings</a>
    </nav>
@endsection
