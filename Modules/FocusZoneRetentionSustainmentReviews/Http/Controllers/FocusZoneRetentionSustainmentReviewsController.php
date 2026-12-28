<?php

namespace App\Modules\FocusZoneRetentionSustainmentReviews\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FocusZoneRetentionSustainmentReviewsController extends Controller
{
    private string $table = 'focus_zone_retention_sustainment_reviews';

    public function index()
    {
        $rows = DB::table($this->table)->where('user_id', auth()->id())
            ->orderByDesc('reviewed_on')->paginate(15);
        return view('focus-zone-retention-sustainment-reviews.index', compact('rows'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'review_title' => 'required|string|max:180',
            'reviewed_on' => 'required|date',
            'health_score' => 'nullable|integer|min:1|max:100',
            'decision' => 'required|in:continue,adjust,escalate,close',
            'observations' => 'nullable|string|max:5000',
            'next_steps' => 'nullable|string|max:5000',
        ]);
        $data['user_id'] = auth()->id();
        DB::table($this->table)->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Sustainment review saved.');
    }

    public function destroy(int $id)
    {
        DB::table($this->table)->where('id', $id)->where('user_id', auth()->id())->delete();
        return back()->with('success', 'Review deleted.');
    }
}
