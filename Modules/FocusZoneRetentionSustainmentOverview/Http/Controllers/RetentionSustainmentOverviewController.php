<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RetentionSustainmentOverviewController extends Controller
{
    public function index()
    {
        $uid = Auth::id();
        $reviews = ['total' => 0, 'planned' => 0, 'in_progress' => 0, 'completed' => 0];
        $actions = ['total' => 0, 'planned' => 0, 'active' => 0, 'paused' => 0, 'completed' => 0, 'overdue' => 0];

        $reviewTable = 'focus_zone_retention_post_closure_reviews';
        if (Schema::hasTable($reviewTable)) {
            $q = DB::table($reviewTable)->where('user_id', $uid);
            $reviews['total'] = (clone $q)->count();
            foreach (['planned', 'in_progress', 'completed'] as $s) {
                $reviews[$s] = (clone $q)->where('review_status', $s)->count();
            }
        }

        $actionTable = 'focus_zone_retention_sustainment_actions';
        if (Schema::hasTable($actionTable)) {
            $q = DB::table($actionTable)->where('user_id', $uid);
            $actions['total'] = (clone $q)->count();
            foreach (['planned', 'active', 'paused', 'completed'] as $s) {
                $actions[$s] = (clone $q)->where('status', $s)->count();
            }
            $actions['overdue'] = (clone $q)->whereIn('status', ['planned', 'active'])
                ->whereNotNull('target_date')->whereDate('target_date', '<', now()->toDateString())->count();
        }

        return view('focus-zone-retention-sustainment-overview.index', compact('reviews', 'actions'));
    }
}
