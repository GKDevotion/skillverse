<?php

namespace Modules\InstructorAvailability\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\InstructorAvailability\Models\AvailabilitySlot;

class AvailabilityController extends Controller
{
    public function index(Request $request)
    {
        $slots = AvailabilitySlot::query()
            ->where('instructor_id', $request->user()->id)
            ->orderByDesc('starts_at')->paginate(20);

        return view('instructor-availability::index', compact('slots'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'meeting_type' => ['required', Rule::in(['online', 'in_person'])],
            'meeting_url' => ['nullable', 'url', 'max:2048', 'required_if:meeting_type,online'],
            'instructor_note' => ['nullable', 'string', 'max:2000'],
        ]);

        if (($data['meeting_type'] ?? '') === 'online' && !str_starts_with($data['meeting_url'] ?? '', 'https://')) {
            return back()->withErrors(['meeting_url' => 'Online meeting links must use HTTPS.'])->withInput();
        }

        $data['instructor_id'] = $request->user()->id;
        $data['status'] = 'open';
        AvailabilitySlot::create($data);

        return back()->with('success', 'Availability slot created.');
    }

    public function destroy(Request $request, AvailabilitySlot $slot)
    {
        abort_unless((int) $slot->instructor_id === (int) $request->user()->id, 403);
        abort_if($slot->status !== 'open', 422, 'Only open slots can be removed.');
        $slot->delete();

        return back()->with('success', 'Availability slot removed.');
    }
}
