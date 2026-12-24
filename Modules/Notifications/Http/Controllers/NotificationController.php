<?php

namespace Modules\Notifications\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Notifications\Models\SkillVerseNotification;
use Modules\Notifications\Models\NotificationPreference;
use Modules\Notifications\Services\NotificationService;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = SkillVerseNotification::where('user_id', $request->user()->id)
            ->latest()->paginate(20);

        $preferences = NotificationPreference::where('user_id', $request->user()->id)
            ->where('channel', 'in_app')->get()->keyBy('notification_type');

        return view('notifications::index', compact('notifications', 'preferences'));
    }

    public function read(Request $request, SkillVerseNotification $notification)
    {
        abort_unless($notification->user_id === $request->user()->id, 403);
        $notification->update(['read_at' => $notification->read_at ?? now()]);

        if ($notification->action_url && str_starts_with($notification->action_url, url('/'))) {
            return redirect()->to($notification->action_url);
        }

        return back()->with('success', 'Notification marked as read.');
    }

    public function readAll(Request $request, NotificationService $service)
    {
        $service->markAllRead($request->user()->id);
        return back()->with('success', 'All notifications marked as read.');
    }

    public function savePreferences(Request $request)
    {
        $data = $request->validate([
            'preferences' => ['nullable', 'array'],
            'preferences.*' => ['required', 'boolean'],
        ]);

        foreach ($data['preferences'] ?? [] as $type => $enabled) {
            abort_unless(preg_match('/^[a-z0-9_.-]{1,60}$/i', (string) $type), 422);
            NotificationPreference::updateOrCreate(
                ['user_id' => $request->user()->id, 'channel' => 'in_app', 'notification_type' => $type],
                ['enabled' => $enabled]
            );
        }

        return back()->with('success', 'Notification preferences saved.');
    }
}
