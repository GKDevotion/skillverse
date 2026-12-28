<?php

namespace App\Modules\FocusZoneRetentionImprovementLessons\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FocusZoneRetentionImprovementLessonsController extends Controller
{
    private string $table = 'focus_zone_retention_improvement_lessons';

    public function index()
    {
        $uid = auth()->id();
        $plans = DB::table('focus_zone_retention_improvement_action_plans')
            ->where('user_id', $uid)->orderBy('title')->get(['id', 'title']);
        $rows = DB::table($this->table)->where('user_id', $uid)
            ->orderByDesc('created_at')->paginate(15);
        return view('focus-zone-retention-improvement-lessons.index', compact('rows', 'plans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'action_plan_id' => 'nullable|integer|min:1',
            'lesson_title' => 'required|string|max:180',
            'lesson_type' => 'required|in:success,challenge,learning,practice',
            'context' => 'nullable|string|max:5000',
            'lesson_learned' => 'required|string|max:5000',
            'recommended_practice' => 'nullable|string|max:5000',
            'visibility' => 'required|in:private,account',
        ]);

        if (!empty($data['action_plan_id'])) {
            abort_unless(
                DB::table('focus_zone_retention_improvement_action_plans')
                    ->where('id', $data['action_plan_id'])
                    ->where('user_id', auth()->id())->exists(),
                422,
                'The selected action plan is not available in your account.'
            );
        }

        $data['user_id'] = auth()->id();
        DB::table($this->table)->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Lesson learned saved.');
    }

    public function destroy(int $id)
    {
        DB::table($this->table)->where('id', $id)->where('user_id', auth()->id())->delete();
        return back()->with('success', 'Lesson deleted.');
    }
}
