<?php

namespace App\Modules\FocusZoneRetentionOutcomeMeasures\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FocusZoneRetentionOutcomeMeasuresController extends Controller
{
    private string $table = 'focus_zone_retention_outcome_measures';

    public function index()
    {
        $rows = DB::table($this->table)->where('user_id', auth()->id())
            ->orderByDesc('measured_on')->paginate(15);
        return view('focus-zone-retention-outcome-measures.index', compact('rows'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'measure_name' => 'required|string|max:180',
            'unit' => 'nullable|string|max:40',
            'baseline_value' => 'nullable|numeric|between:-99999999999,99999999999',
            'target_value' => 'nullable|numeric|between:-99999999999,99999999999',
            'actual_value' => 'nullable|numeric|between:-99999999999,99999999999',
            'measured_on' => 'required|date',
            'status' => 'required|in:tracking,on_target,below_target,achieved,paused',
            'notes' => 'nullable|string|max:5000',
        ]);
        $data['user_id'] = auth()->id();
        DB::table($this->table)->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Outcome measure saved.');
    }

    public function destroy(int $id)
    {
        DB::table($this->table)->where('id', $id)->where('user_id', auth()->id())->delete();
        return back()->with('success', 'Outcome measure deleted.');
    }
}
