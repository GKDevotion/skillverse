<?php

namespace Modules\Bookmarks\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Bookmarks\Models\SavedItem;

class BookmarkController extends Controller
{
    private const TYPES = ['course', 'article', 'challenge', 'event'];

    public function index(Request $request)
    {
        $items = SavedItem::forUser((int) $request->user()->id)
            ->latest()->paginate(20);

        return view('bookmarks::index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_type' => ['required', Rule::in(self::TYPES)],
            'item_id' => ['required', 'integer', 'min:1'],
            'label' => ['nullable', 'string', 'max:191'],
        ]);

        SavedItem::firstOrCreate([
            'user_id' => $request->user()->id,
            'item_type' => $data['item_type'],
            'item_id' => $data['item_id'],
        ], ['label' => $data['label'] ?? null]);

        return back()->with('success', 'Saved to your learning list.');
    }

    public function destroy(Request $request, SavedItem $savedItem)
    {
        abort_unless((int) $savedItem->user_id === (int) $request->user()->id, 403);
        $savedItem->delete();

        return back()->with('success', 'Item removed from your saved list.');
    }
}
