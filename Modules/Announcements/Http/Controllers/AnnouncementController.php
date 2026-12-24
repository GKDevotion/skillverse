<?php

namespace Modules\Announcements\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Announcements\Models\Announcement;
use Modules\Announcements\Models\AnnouncementRead;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $announcements = Announcement::visible()
            ->where(function($q) use ($request) {
                $q->where('audience','all');
                if ($request->user()) $q->orWhere('audience','members');
            })->latest()->paginate(15);

        $readIds = $request->user()
            ? AnnouncementRead::where('user_id',$request->user()->id)->whereNotNull('read_at')->pluck('announcement_id')->all()
            : [];

        return view('announcements::index', compact('announcements','readIds'));
    }

    public function markRead(Request $request, Announcement $announcement)
    {
        abort_unless($announcement->status === 'published', 404);
        AnnouncementRead::updateOrCreate(
            ['announcement_id'=>$announcement->id,'user_id'=>$request->user()->id],
            ['read_at'=>now()]
        );
        return back()->with('success','Announcement marked as read.');
    }
}
