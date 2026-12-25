<?php

namespace Modules\TriggerStrategyLinks\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\TriggerStrategyLinks\Models\TriggerStrategyLink;

class TriggerStrategyLinkController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $triggers = DB::table('distraction_triggers')
            ->where('user_id', $userId)->where('is_active', true)
            ->orderBy('trigger_name')->get();

        $strategies = DB::table('distraction_strategies')
            ->where('user_id', $userId)->where('is_active', true)
            ->orderBy('title')->get();

        $links = DB::table('trigger_strategy_links as l')
            ->join('distraction_triggers as t', function ($join) use ($userId) {
                $join->on('t.id', '=', 'l.distraction_trigger_id')->where('t.user_id', '=', $userId);
            })
            ->join('distraction_strategies as s', function ($join) use ($userId) {
                $join->on('s.id', '=', 'l.distraction_strategy_id')->where('s.user_id', '=', $userId);
            })
            ->where('l.user_id', $userId)
            ->select('l.*', 't.trigger_name', 's.title as strategy_title')
            ->orderByDesc('l.created_at')->get();

        return view('triggerstrategylinks::index', compact('triggers', 'strategies', 'links'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'distraction_trigger_id' => ['required', 'integer'],
            'distraction_strategy_id' => ['required', 'integer'],
            'personal_note' => ['nullable', 'string', 'max:500'],
        ]);

        $userId = $request->user()->id;

        $triggerExists = DB::table('distraction_triggers')
            ->where('id', $data['distraction_trigger_id'])->where('user_id', $userId)->exists();
        $strategyExists = DB::table('distraction_strategies')
            ->where('id', $data['distraction_strategy_id'])->where('user_id', $userId)->exists();

        abort_unless($triggerExists && $strategyExists, 404);

        TriggerStrategyLink::updateOrCreate([
            'user_id' => $userId,
            'distraction_trigger_id' => $data['distraction_trigger_id'],
            'distraction_strategy_id' => $data['distraction_strategy_id'],
        ], [
            'personal_note' => $data['personal_note'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', 'Prevention strategy linked to trigger.');
    }

    public function toggle(Request $request, TriggerStrategyLink $link)
    {
        abort_unless($link->user_id === $request->user()->id, 403);
        $link->update(['is_active' => ! $link->is_active]);

        return back()->with('success', 'Link status updated.');
    }

    public function destroy(Request $request, TriggerStrategyLink $link)
    {
        abort_unless($link->user_id === $request->user()->id, 403);
        $link->delete();

        return back()->with('success', 'Link removed.');
    }
}
