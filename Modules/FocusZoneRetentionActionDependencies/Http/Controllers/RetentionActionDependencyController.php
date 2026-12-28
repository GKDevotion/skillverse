<?php

namespace Modules\FocusZoneRetentionActionDependencies\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneRetentionActionDependencies\Models\RetentionActionDependency;

class RetentionActionDependencyController extends Controller
{
    private function ownedActionIds(int $userId): array
    {
        return DB::table('focus_zone_retention_review_actions')
            ->where('user_id', $userId)->pluck('id')->map(fn ($id) => (int) $id)->all();
    }

    private function reaches(int $userId, int $from, int $target, array $seen = []): bool
    {
        if ($from === $target) return true;
        if (in_array($from, $seen, true)) return false;
        $seen[] = $from;
        $next = RetentionActionDependency::where('user_id', $userId)
            ->where('action_id', $from)->where('status', 'active')
            ->pluck('depends_on_action_id');
        foreach ($next as $id) {
            if ($this->reaches($userId, (int) $id, $target, $seen)) return true;
        }
        return false;
    }

    public function index(Request $request)
    {
        $userId = (int) $request->user()->id;
        $items = RetentionActionDependency::where('user_id', $userId)
            ->latest()->paginate(20);
        $actions = DB::table('focus_zone_retention_review_actions')
            ->where('user_id', $userId)->orderBy('action_title')->get();
        return view('focus-zone-retention-action-dependencies::index', compact('items', 'actions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'action_id' => ['required', 'integer', 'different:depends_on_action_id'],
            'depends_on_action_id' => ['required', 'integer'],
            'dependency_note' => ['nullable', 'string', 'max:500'],
        ]);
        $userId = (int) $request->user()->id;
        $owned = $this->ownedActionIds($userId);
        abort_unless(in_array((int) $data['action_id'], $owned, true)
            && in_array((int) $data['depends_on_action_id'], $owned, true), 404);
        if ($this->reaches($userId, (int) $data['depends_on_action_id'], (int) $data['action_id'])) {
            return back()->withErrors(['depends_on_action_id' => 'This dependency would create a cycle.'])->withInput();
        }
        RetentionActionDependency::firstOrCreate(
            ['user_id' => $userId, 'action_id' => $data['action_id'], 'depends_on_action_id' => $data['depends_on_action_id']],
            ['dependency_note' => $data['dependency_note'] ?? null, 'status' => 'active']
        );
        return back()->with('success', 'Dependency saved.');
    }

    public function destroy(Request $request, RetentionActionDependency $dependency)
    {
        abort_unless((int) $dependency->user_id === (int) $request->user()->id, 404);
        $dependency->delete();
        return back()->with('success', 'Dependency removed.');
    }
}
