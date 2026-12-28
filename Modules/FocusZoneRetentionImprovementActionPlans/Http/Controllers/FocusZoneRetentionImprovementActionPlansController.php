<?php

namespace App\Modules\FocusZoneRetentionImprovementActionPlans\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FocusZoneRetentionImprovementActionPlansController extends Controller
{
    private string $table = 'focus_zone_retention_improvement_action_plans';

    public function index()
    {
        $uid = auth()->id();
        $opportunities = Schema::hasTable('focus_zone_retention_improvement_opportunities')
            ? DB::table('focus_zone_retention_improvement_opportunities')
                ->where('user_id', $uid)->orderBy('title')->get(['id', 'title']) : collect();

        $rows = DB::table($this->table)->where('user_id', $uid)
            ->orderByRaw("CASE status WHEN 'in_progress' THEN 1 WHEN 'planned' THEN 2 WHEN 'blocked' THEN 3 WHEN 'completed' THEN 4 ELSE 5 END")
            ->orderBy('due_date')->paginate(15);

        return view('focus-zone-retention-improvement-action-plans.index', compact('rows', 'opportunities'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'opportunity_id' => 'nullable|integer|min:1',
            'title' => 'required|string|max:180',
            'objective' => 'nullable|string|max:5000',
            'owner_label' => 'nullable|string|max:120',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:planned,in_progress,blocked,completed,cancelled',
            'success_criteria' => 'nullable|string|max:5000',
        ]);

        if (!empty($data['opportunity_id'])) {
            abort_unless(
                Schema::hasTable('focus_zone_retention_improvement_opportunities')
                && DB::table('focus_zone_retention_improvement_opportunities')
                    ->where('id', $data['opportunity_id'])->where('user_id', auth()->id())->exists(),
                422,
                'The selected opportunity is not available in your account.'
            );
        }

        $data['user_id'] = auth()->id();
        DB::table($this->table)->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Improvement action plan created.');
    }

    public function destroy(int $id)
    {
        DB::table($this->table)->where('id', $id)->where('user_id', auth()->id())->delete();
        return back()->with('success', 'Action plan deleted.');
    }
}
