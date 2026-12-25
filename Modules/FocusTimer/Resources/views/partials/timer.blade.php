@php
    $timerPreferences = \Modules\FocusPreferences\Models\FocusPreference::firstOrCreate(['user_id' => auth()->id()]);
@endphp
<div class="card border-0 shadow-sm my-4" id="skillverse-focus-timer"
     data-focus-minutes="{{ $timerPreferences->focus_minutes }}"
     data-short-break="{{ $timerPreferences->short_break_minutes }}"
     data-long-break="{{ $timerPreferences->long_break_minutes }}"
     data-sound="{{ $timerPreferences->sound_enabled ? '1' : '0' }}">
    <div class="card-body text-center">
        <div class="text-muted small text-uppercase">Focus timer</div>
        <div class="display-3 fw-semibold my-2" data-timer-display>{{ sprintf('%02d:%02d', $timerPreferences->focus_minutes, 0) }}</div>
        <div class="text-muted mb-3" data-timer-state>Ready for a focus session</div>
        <div class="d-flex justify-content-center flex-wrap gap-2">
            <button type="button" class="btn btn-primary" data-timer-start>Start</button>
            <button type="button" class="btn btn-outline-secondary" data-timer-pause disabled>Pause</button>
            <button type="button" class="btn btn-outline-danger" data-timer-reset>Reset</button>
        </div>
        <div class="small text-muted mt-3">When the timer finishes, record the completed session using the Study Focus form.</div>
    </div>
</div>
<script src="{{ asset('assets/js/skillverse-focus-timer.js') }}" defer></script>
