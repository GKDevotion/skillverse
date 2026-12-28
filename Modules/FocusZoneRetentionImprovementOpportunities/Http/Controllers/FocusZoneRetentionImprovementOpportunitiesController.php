<?php

namespace App\Modules\FocusZoneRetentionImprovementOpportunities\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FocusZoneRetentionImprovementOpportunitiesController extends Controller
{
    private string $table = 'focus_zone_retention_improvement_opportunities';

    public function index()
    {
        $rows = DB::table($this->table)->where('user_id', auth()->id())
            ->orderByRaw("CASE priority WHEN 'critical' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END")
            ->orderBy('target_date')->paginate(15);
        return view('focus-zone-retention-improvement-opportunities.index', compact('rows'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'opportunity' => 'nullable|string|max:5000',
            'priority' => 'required|in:low,medium,high,critical',
            'status' => 'required|in:identified,planned,in_progress,implemented,deferred,rejected',
            'target_date' => 'nullable|date',
            'owner_label' => 'nullable|string|max:120',
            'expected_benefit' => 'nullable|string|max:3000',
            'outcome_notes' => 'nullable|string|max:5000',
        ]);
        $data['user_id'] = auth()->id();
        DB::table($this->table)->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Improvement opportunity recorded.');
    }

    public function destroy(int $id)
    {
        DB::table($this->table)->where('id', $id)->where('user_id', auth()->id())->delete();
        return back()->with('success', 'Opportunity deleted.');
    }
}
