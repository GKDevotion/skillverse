<?php
namespace Modules\FocusZones\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZones\Models\FocusZone;
class FocusZoneController extends Controller {
    public function index(Request $request) {
        $zones = FocusZone::where('user_id',$request->user()->id)->latest()->get();
        return view('focuszones::index', compact('zones'));
    }
    public function store(Request $request) {
        $data = $request->validate(['name'=>'required|string|max:100','zone_type'=>'required|in:workspace,digital,study,reading,other','description'=>'nullable|string|max:2000']);
        $request->user() && FocusZone::create($data + ['user_id'=>$request->user()->id]);
        return back()->with('success','Focus zone created.');
    }
    public function toggle(Request $request, FocusZone $zone) {
        abort_unless($zone->user_id === $request->user()->id, 403);
        $zone->update(['is_active'=>!$zone->is_active]); return back()->with('success','Zone updated.');
    }
    public function destroy(Request $request, FocusZone $zone) {
        abort_unless($zone->user_id === $request->user()->id, 403);
        $zone->delete(); return back()->with('success','Zone deleted.');
    }
}
