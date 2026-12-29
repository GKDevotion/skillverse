<?php

namespace App\Http\Controllers;

use App\Models\CourseUpdateNotificationRecord;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourseUpdateNotificationRecordController extends Controller
{
    public function index(Request $request): View
    {
        $records = CourseUpdateNotificationRecord::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('skillverse.course_update_notification_records.index', compact('records'));
    }

    public function create(): View
    {
        return view('skillverse.course_update_notification_records.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        CourseUpdateNotificationRecord::create($data);

        return redirect()->route('course_update_notification_records.index')->with('success', 'Record created successfully.');
    }

    public function edit(Request $request, CourseUpdateNotificationRecord $record): View
    {
        $this->authorizeOwner($request, $record);

        return view('skillverse.course_update_notification_records.edit', compact('record'));
    }

    public function update(Request $request, CourseUpdateNotificationRecord $record): RedirectResponse
    {
        $this->authorizeOwner($request, $record);
        $record->update($this->validated($request));

        return redirect()->route('course_update_notification_records.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, CourseUpdateNotificationRecord $record): RedirectResponse
    {
        $this->authorizeOwner($request, $record);
        $record->delete();

        return redirect()->route('course_update_notification_records.index')->with('success', 'Record moved to trash.');
    }

    private function authorizeOwner(Request $request, CourseUpdateNotificationRecord $record): void
    {
        abort_unless((int) $record->user_id === (int) $request->user()->id, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:open,in_review,approved,rejected,completed,on_hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);
    }
}
