<?php

namespace Modules\FocusEnvironment\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusEnvironment\Models\FocusEnvironmentCheck;
use Modules\FocusEnvironment\Models\FocusEnvironmentItem;

class FocusEnvironmentController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $items = FocusEnvironmentItem::where('user_id', $userId)
            ->orderBy('sort_order')->orderBy('item_name')->get();

        $todayCheck = FocusEnvironmentCheck::where('user_id', $userId)
            ->whereDate('checked_on', today())->first();

        return view('focusenvironment::index', compact('items', 'todayCheck'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_name' => ['required', 'string', 'max:140'],
            'category' => ['required', 'in:workspace,digital,comfort,planning,other'],
            'details' => ['nullable', 'string', 'max:500'],
            'is_required' => ['nullable', 'boolean'],
        ]);

        FocusEnvironmentItem::create($data + [
            'user_id' => $request->user()->id,
            'is_required' => $request->boolean('is_required'),
        ]);

        return back()->with('success', 'Checklist item added.');
    }

    public function saveCheck(Request $request)
    {
        $data = $request->validate([
            'checked_ids' => ['nullable', 'array'],
            'checked_ids.*' => ['integer'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $userId = $request->user()->id;
        $activeIds = FocusEnvironmentItem::where('user_id', $userId)
            ->where('is_active', true)->pluck('id')->all();

        $checkedIds = collect($data['checked_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->intersect($activeIds)
            ->unique();

        FocusEnvironmentCheck::updateOrCreate(
            ['user_id' => $userId, 'checked_on' => today()->toDateString()],
            [
                'items_checked' => $checkedIds->count(),
                'items_total' => count($activeIds),
                'note' => $data['note'] ?? null,
            ]
        );

        return back()->with('success', 'Today’s environment check saved.');
    }

    public function toggle(Request $request, FocusEnvironmentItem $item)
    {
        abort_unless($item->user_id === $request->user()->id, 403);
        $item->update(['is_active' => ! $item->is_active]);

        return back()->with('success', 'Checklist item status updated.');
    }

    public function destroy(Request $request, FocusEnvironmentItem $item)
    {
        abort_unless($item->user_id === $request->user()->id, 403);
        $item->delete();

        return back()->with('success', 'Checklist item deleted.');
    }

    public function history(Request $request)
    {
        $checks = FocusEnvironmentCheck::where('user_id', $request->user()->id)
            ->orderByDesc('checked_on')->paginate(15);

        return view('focusenvironment::history', compact('checks'));
    }
}
