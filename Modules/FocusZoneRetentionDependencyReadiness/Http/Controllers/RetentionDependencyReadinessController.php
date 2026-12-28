<?php

namespace Modules\FocusZoneRetentionDependencyReadiness\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RetentionDependencyReadinessController extends Controller
{
    public function index(Request $request)
    {
        $userId = (int) $request->user()->id;
        $actions = DB::table('focus_zone_retention_review_actions')
            ->where('user_id', $userId)->get()->keyBy('id');
        $dependencies = DB::table('focus_zone_retention_action_dependencies')
            ->where('user_id', $userId)->where('status', 'active')->get();

        $rows = $dependencies->map(function ($dependency) use ($actions) {
            $action = $actions->get($dependency->action_id);
            $prerequisite = $actions->get($dependency->depends_on_action_id);
            $prerequisiteStatus = $prerequisite->status ?? 'unknown';
            $isComplete = in_array(strtolower((string) $prerequisiteStatus), ['completed', 'complete', 'closed'], true);
            return (object) [
                'action_title' => $action->action_title ?? 'Unavailable action',
                'prerequisite_title' => $prerequisite->action_title ?? 'Unavailable prerequisite',
                'prerequisite_status' => $prerequisiteStatus,
                'readiness' => $isComplete ? 'ready' : 'waiting',
                'note' => $dependency->dependency_note,
            ];
        });
        $summary = [
            'total' => $rows->count(),
            'ready' => $rows->where('readiness', 'ready')->count(),
            'waiting' => $rows->where('readiness', 'waiting')->count(),
        ];
        return view('focus-zone-retention-dependency-readiness::index', compact('rows', 'summary'));
    }
}
