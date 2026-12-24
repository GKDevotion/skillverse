<?php

namespace Modules\Instructors\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Instructors\Models\InstructorProfile;

class InstructorController extends Controller
{
    public function dashboard()
    {
        $profile = InstructorProfile::where('user_id', Auth::id())->first();
        return view('instructors::dashboard', compact('profile'));
    }

    public function apply(Request $request)
    {
        $data = $request->validate([
            'public_name' => ['required', 'string', 'max:120'],
            'headline' => ['nullable', 'string', 'max:160'],
            'biography' => ['nullable', 'string', 'max:5000'],
            'website_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $profile = InstructorProfile::firstOrNew(['user_id' => Auth::id()]);
        if ($profile->status === 'approved') {
            return back()->with('status', 'Your instructor profile is already approved.');
        }

        $profile->fill([
            'public_name' => $data['public_name'],
            'headline' => $data['headline'] ?? null,
            'bio' => $data['biography'] ?? null,
            'website_url' => $data['website_url'] ?? null,
        ]);

        $profile->status = 'pending';
        $profile->admin_note = null;
        $profile->reviewed_at = null;
        $profile->reviewed_by = null;
        $profile->save();

        return redirect()->route('instructors.dashboard')->with('status', 'Your application has been submitted for review.');
    }
}
