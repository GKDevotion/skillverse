<?php

namespace Modules\InstructorDirectory\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\InstructorDirectory\Models\InstructorDirectoryProfile;

class InstructorDirectoryController extends Controller
{
    public function index(Request $request)
    {
        $profiles = InstructorDirectoryProfile::query()
            ->where('status', 'approved')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%' . addcslashes($request->string('q')->toString(), '%_') . '%';
                $query->where(function ($q) use ($term) {
                    $q->where('public_name', 'like', $term)
                      ->orWhere('headline', 'like', $term)
                      ->orWhere('expertise', 'like', $term);
                });
            })
            ->orderBy('public_name')
            ->paginate(18)->withQueryString();

        return view('instructor-directory::index', compact('profiles'));
    }

    public function edit(Request $request)
    {
        $profile = InstructorDirectoryProfile::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['status' => 'pending']
        );

        return view('instructor-directory::edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = InstructorDirectoryProfile::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['status' => 'pending']
        );

        $data = $request->validate([
            'public_name' => ['required', 'string', 'max:120'],
            'headline' => ['nullable', 'string', 'max:160'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'expertise' => ['nullable', 'string', 'max:500'],
            'website_url' => ['nullable', 'url', 'max:2048'],
        ]);

        if (!empty($data['website_url']) && !str_starts_with($data['website_url'], 'https://')) {
            return back()->withErrors(['website_url' => 'Please use an HTTPS website URL.'])->withInput();
        }

        $data['status'] = $profile->status === 'approved' ? 'pending' : $profile->status;
        $profile->fill($data)->save();

        return back()->with('success', 'Profile saved. Changes may require administrator approval.');
    }

    public function show(string $profile)
    {
        $item = InstructorDirectoryProfile::where('status', 'approved')
            ->where('user_id', $profile)
            ->firstOrFail();

        return view('instructor-directory::show', ['profile' => $item]);
    }
}
