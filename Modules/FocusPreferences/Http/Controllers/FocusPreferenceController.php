<?php

namespace Modules\FocusPreferences\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusPreferences\Models\FocusPreference;

class FocusPreferenceController extends Controller
{
    public function edit(Request $request)
    {
        $preference = FocusPreference::firstOrCreate(['user_id' => $request->user()->id]);
        return view('focuspreferences::edit', compact('preference'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'focus_minutes' => ['required', 'integer', 'min:5', 'max:90'],
            'short_break_minutes' => ['required', 'integer', 'min:1', 'max:30'],
            'long_break_minutes' => ['required', 'integer', 'min:5', 'max:60'],
            'sessions_before_long_break' => ['required', 'integer', 'min:2', 'max:8'],
            'sound_enabled' => ['nullable', 'boolean'],
        ]);
        $data['sound_enabled'] = $request->boolean('sound_enabled');
        FocusPreference::updateOrCreate(['user_id' => $request->user()->id], $data);
        return redirect()->route('focus-preferences.edit')->with('success', 'Focus preferences updated.');
    }
}
