<?php
namespace Modules\ZoneChecklist\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\ZoneChecklist\Models\ZoneChecklistItem;
use Modules\ZoneChecklist\Models\ZoneChecklistCompletion;
use Modules\FocusZones\Models\FocusZone;
class ZoneChecklistController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $zones = FocusZone::where('user_id', $userId)->where('is_active', true)->orderBy('name')->get();
        $items = ZoneChecklistItem::where('user_id', $userId)->where('is_active', true)->orderBy('sort_order')->orderBy('label')->get();
        $doneIds = ZoneChecklistCompletion::where('user_id', $userId)->whereDate('completed_on', today())->pluck('zone_checklist_item_id')->all();
        return view('zonechecklist::index', compact('zones', 'items', 'doneIds'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'label' => 'required|string|max:150',
            'focus_zone_id' => 'nullable|integer',
            'check_group' => 'required|in:workspace,digital,comfort,planning,other',
            'is_essential' => 'nullable|boolean'
        ]);
        if (!empty($data['focus_zone_id'])) {
            abort_unless(FocusZone::where('id', $data['focus_zone_id'])->where('user_id', $request->user()->id)->exists(), 403);
        }
        ZoneChecklistItem::create($data + ['user_id' => $request->user()->id, 'is_essential' => $request->boolean('is_essential')]);
        return back()->with('success', 'Checklist item added.');
    }
    public function complete(Request $request)
    {
        $data = $request->validate(['item_ids' => 'nullable|array', 'item_ids.*' => 'integer']);
        $userId = $request->user()->id;
        $validIds = ZoneChecklistItem::where('user_id', $userId)->where('is_active', true)->whereIn('id', $data['item_ids'] ?? [])->pluck('id')->all();
        DB::transaction(function () use ($userId, $validIds) {
            ZoneChecklistCompletion::where('user_id', $userId)->whereDate('completed_on', today())->delete();
            foreach ($validIds as $id) {
                ZoneChecklistCompletion::create(['user_id' => $userId, 'zone_checklist_item_id' => $id, 'completed_on' => today()]);
            }
        });
        return back()->with('success', 'Today’s checklist saved.');
    }
    public function toggle(Request $request, ZoneChecklistItem $item)
    {
        abort_unless($item->user_id === $request->user()->id, 403);
        $item->update(['is_active' => !$item->is_active]);
        return back()->with('success', 'Checklist item updated.');
    }
    public function destroy(Request $request, ZoneChecklistItem $item)
    {
        abort_unless($item->user_id === $request->user()->id, 403);
        $item->delete();
        return back()->with('success', 'Checklist item deleted.');
    }
}
