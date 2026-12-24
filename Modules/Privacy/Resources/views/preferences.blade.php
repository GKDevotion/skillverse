@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width:760px">
    <h1 class="h3 mb-2">Privacy preferences</h1>
    <p class="text-muted">Choose which optional technologies SkillVerse may use. Essential storage is always active for security and core site functions.</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('privacy.preferences.store') }}" class="card card-body">
        @csrf
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" checked disabled id="essential">
            <label class="form-check-label" for="essential"><strong>Essential</strong> <span class="text-muted">Required for login, security and core functionality.</span></label>
        </div>
        @foreach(['analytics' => 'Analytics', 'advertising' => 'Advertising', 'personalization' => 'Personalization'] as $key => $label)
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="{{ $key }}" value="1" id="{{ $key }}"
                    @checked(old($key, $latest?->{$key} ?? false))>
                <label class="form-check-label" for="{{ $key }}"><strong>{{ $label }}</strong></label>
            </div>
        @endforeach
        <button class="btn btn-primary align-self-start" type="submit">Save preferences</button>
    </form>
    <p class="small text-muted mt-3">You can change these choices later. This page records account-level preference changes; the cookie banner separately stores guest choices in this browser.</p>
</div>
@endsection
