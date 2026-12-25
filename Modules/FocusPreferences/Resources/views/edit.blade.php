@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:760px">
    <h1 class="h3 mb-1">Focus Preferences</h1><p class="text-muted mb-4">Set your preferred focus and break durations.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('focus-preferences.update') }}">@csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Focus duration (minutes)</label><input class="form-control" type="number" name="focus_minutes" min="5" max="90" required value="{{ old('focus_minutes',$preference->focus_minutes) }}"></div>
                <div class="col-md-6"><label class="form-label">Short break (minutes)</label><input class="form-control" type="number" name="short_break_minutes" min="1" max="30" required value="{{ old('short_break_minutes',$preference->short_break_minutes) }}"></div>
                <div class="col-md-6"><label class="form-label">Long break (minutes)</label><input class="form-control" type="number" name="long_break_minutes" min="5" max="60" required value="{{ old('long_break_minutes',$preference->long_break_minutes) }}"></div>
                <div class="col-md-6"><label class="form-label">Focus sessions before long break</label><input class="form-control" type="number" name="sessions_before_long_break" min="2" max="8" required value="{{ old('sessions_before_long_break',$preference->sessions_before_long_break) }}"></div>
                <div class="col-12"><input type="hidden" name="sound_enabled" value="0"><div class="form-check"><input class="form-check-input" type="checkbox" name="sound_enabled" value="1" id="sound_enabled" @checked($preference->sound_enabled)><label class="form-check-label" for="sound_enabled">Enable timer completion sound (where supported)</label></div></div>
            </div>
            @if($errors->any())<div class="alert alert-danger mt-3">{{ $errors->first() }}</div>@endif
            <button class="btn btn-primary mt-3">Save preferences</button>
        </form>
    </div></div>
</div>
@endsection
