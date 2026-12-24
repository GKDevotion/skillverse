<?php

namespace Modules\Announcements\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Announcements\Models\Announcement;

class AdminAnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->paginate(20);
        return view('announcements::admin.index', compact('announcements'));
    }

    public function create()
    {
        return view('announcements::admin.form', ['announcement'=>new Announcement()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['created_by'] = $request->user()->id;
        $announcement = Announcement::create($data);
        return redirect()->route('admin.announcements.edit',$announcement)->with('success','Announcement created.');
    }

    public function edit(Announcement $announcement)
    {
        return view('announcements::admin.form', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $announcement->update($this->validated($request));
        return back()->with('success','Announcement updated.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return redirect()->route('admin.announcements.index')->with('success','Announcement deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'=>['required','string','max:191'],
            'summary'=>['nullable','string','max:1000'],
            'body'=>['required','string','max:30000'],
            'audience'=>['required',Rule::in(['all','members'])],
            'status'=>['required',Rule::in(['draft','published','archived'])],
            'starts_at'=>['nullable','date'],
            'ends_at'=>['nullable','date','after_or_equal:starts_at'],
        ]);
    }
}
