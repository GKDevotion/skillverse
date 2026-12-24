<?php
namespace Modules\Profiles\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\Profiles\Models\UserProfile;
class ProfileController extends Controller
{
    public function show(string $username)
    {
        $user = \App\Models\User::where('name', $username)->firstOrFail();
        $profile = UserProfile::where('user_id', $user->id)->first();
        abort_if($profile && !$profile->is_public && auth()->id() !== $user->id, 404);
        return view('profiles::show', compact('user', 'profile'));
    }

    public function edit(Request $request)
    {
        $profile = UserProfile::firstOrNew(['user_id' => $request->user()->id]);
        return view('profiles::edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'display_name' => ['nullable', 'string', 'max:120'],
            'headline' => ['nullable', 'string', 'max:160'],
            'bio' => ['nullable', 'string', 'max:3000'],
            'website_url' => ['nullable', 'url', 'max:2048'],
            'location_label' => ['nullable', 'string', 'max:120'],
            'is_public' => ['nullable', 'boolean'],
        ]);
        $data['is_public'] = $request->boolean('is_public');
        UserProfile::updateOrCreate(['user_id' => $request->user()->id], $data);
        return redirect()->route('profiles.edit')->with('success', 'Profile updated.');
    }
}
