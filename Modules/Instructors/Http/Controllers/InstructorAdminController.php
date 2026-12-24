<?php

namespace Modules\Instructors\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Instructors\Models\InstructorProfile;

class InstructorAdminController extends Controller
{
    public function index()
    {
        $applications = InstructorProfile::with('user')->latest()->paginate(20);
        return view('instructors::admin.index', compact('applications'));
    }

    public function review(Request $request, InstructorProfile $profile)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'admin_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $profile->update([
            'status' => $data['status'],
            'admin_note' => $data['admin_notes'] ?? null,
            'reviewed_at' => now(),
            'reviewed_by' => Auth::id(),
        ]);

        return back()->with('status', 'Instructor application updated.');
    }
}
