<?php

namespace App\Modules\FocusZoneRetentionSustainmentEvidence\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FocusZoneRetentionSustainmentEvidenceController extends Controller
{
    private string $table = 'focus_zone_retention_sustainment_evidence';

    public function index()
    {
        $rows = DB::table($this->table)->where('user_id', auth()->id())
            ->latest()->paginate(15);
        return view('focus-zone-retention-sustainment-evidence.index', compact('rows'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'evidence_type' => 'required|in:document,link,metric,feedback,other',
            'reference' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:5000',
            'recorded_on' => 'nullable|date',
        ]);
        $data['user_id'] = auth()->id();
        $data['status'] = 'active';
        DB::table($this->table)->insert($data + [
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return back()->with('success', 'Evidence record added.');
    }

    public function destroy(int $id)
    {
        DB::table($this->table)->where('id', $id)
            ->where('user_id', auth()->id())->delete();
        return back()->with('success', 'Evidence record deleted.');
    }
}
