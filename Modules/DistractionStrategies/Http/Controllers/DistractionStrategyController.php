<?php
namespace Modules\DistractionStrategies\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\DistractionStrategies\Models\DistractionStrategy;
class DistractionStrategyController extends Controller {
    public function index(Request $request) {
        $strategies=DistractionStrategy::where('user_id',$request->user()->id)->orderByDesc('is_active')->orderBy('title')->get();
        return view('distractionstrategies::index',compact('strategies'));
    }
    public function store(Request $request) {
        $data=$request->validate([
            'title'=>'required|string|max:120',
            'description'=>'nullable|string|max:2000',
            'strategy_type'=>'required|in:environment,planning,device,break,general'
        ]);
        $data['user_id']=$request->user()->id;
        DistractionStrategy::create($data);
        return back()->with('success','Strategy saved.');
    }
    public function update(Request $request, DistractionStrategy $strategy) {
        abort_unless($strategy->user_id===$request->user()->id,404);
        $data=$request->validate(['is_active'=>'required|boolean']);
        $strategy->update($data);
        return back()->with('success','Strategy status updated.');
    }
    public function destroy(Request $request, DistractionStrategy $strategy) {
        abort_unless($strategy->user_id===$request->user()->id,404);
        $strategy->delete();
        return back()->with('success','Strategy deleted.');
    }
}
