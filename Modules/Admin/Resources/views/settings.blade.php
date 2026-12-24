@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:900px">
    <h1 class="h3 mb-4">Platform settings</h1>
    <div class="alert alert-warning">Only change settings you understand. Sensitive secrets, API keys and passwords must remain in environment variables, not this database screen.</div>
    <form method="POST" action="{{ route('admin.module.settings.save') }}" class="card card-body">@csrf
        @forelse($settings as $setting)
            <div class="mb-3"><label class="form-label" for="setting-{{ $setting->id }}">{{ $setting->setting_key }}</label><input id="setting-{{ $setting->id }}" class="form-control" name="settings[{{ $setting->setting_key }}]" value="{{ $setting->setting_value }}"></div>
        @empty
            <p class="text-muted">No settings have been seeded yet. Add approved keys through a controlled seeder or administrator workflow.</p>
        @endforelse
        @if($settings->isNotEmpty())<button class="btn btn-primary align-self-start">Save settings</button>@endif
    </form>
</div>
@endsection
