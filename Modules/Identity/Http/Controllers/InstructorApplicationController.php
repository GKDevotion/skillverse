<?php

namespace Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Identity\Models\InstructorProfile;

class InstructorApplicationController extends Controller
{
    public function create(): View
    {
        return view('instructor.apply');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'headline' => ['required', 'string', 'max:160'],
            'bio' => ['required', 'string', 'max:3000'],
            'expertise' => ['required', 'string', 'max:500'],
        ]);

        InstructorProfile::updateOrCreate(
            ['user_id' => $request->user()->id],
            [...$data, 'status' => 'pending', 'admin_note' => null, 'reviewed_at' => null, 'reviewed_by' => null]
        );

        return back()->with('success', 'Your instructor application has been submitted for review.');
    }
}
