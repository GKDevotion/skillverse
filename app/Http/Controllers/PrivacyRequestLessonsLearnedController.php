<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestLessonsLearned;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestLessonsLearnedController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestLessonsLearned::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-lessons-learned.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-lessons-learned.form', ['record' => new PrivacyRequestLessonsLearned()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestLessonsLearned::create($data);

        return redirect()->route('privacy_request_lessons_learned.index')->with('success', 'Lesson created successfully.');
    }

    public function edit(PrivacyRequestLessonsLearned $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-lessons-learned.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestLessonsLearned $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_lessons_learned.index')->with('success', 'Lesson updated successfully.');
    }

    public function destroy(PrivacyRequestLessonsLearned $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_lessons_learned.index')->with('success', 'Lesson deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestLessonsLearned $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:Open,In Progress,Completed,On Hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
