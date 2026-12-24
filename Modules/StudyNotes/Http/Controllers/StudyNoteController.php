<?php

namespace Modules\StudyNotes\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\StudyNotes\Models\StudyNote;

class StudyNoteController extends Controller
{
    public function index(Request $request)
    {
        $notes = StudyNote::query()
            ->where('user_id', $request->user()->id)
            ->latest('is_pinned')
            ->latest()
            ->paginate(15);

        return view('study-notes::index', compact('notes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:30000'],
            'course_id' => ['nullable', 'integer', 'min:1'],
            'lesson_id' => ['nullable', 'integer', 'min:1'],
        ]);

        $request->user()->studyNotes()->create($data);

        return back()->with('success', 'Study note saved.');
    }

    public function update(Request $request, StudyNote $note)
    {
        abort_unless((int) $note->user_id === (int) $request->user()->id, 404);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:30000'],
            'is_pinned' => ['sometimes', 'boolean'],
        ]);

        $note->update($data);

        return back()->with('success', 'Study note updated.');
    }

    public function destroy(Request $request, StudyNote $note)
    {
        abort_unless((int) $note->user_id === (int) $request->user()->id, 404);
        $note->delete();

        return back()->with('success', 'Study note deleted.');
    }
}
