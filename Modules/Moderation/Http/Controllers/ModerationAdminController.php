<?php
namespace Modules\Moderation\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Modules\Moderation\Models\ContentReport;
class ModerationAdminController extends Controller {
    public function index(Request $request) {
        $reports = ContentReport::with(['reporter','reviewer'])
            ->when($request->filled('status'), fn($q)=>$q->where('status',$request->string('status')))
            ->latest()->paginate(25)->withQueryString();
        return view('moderation::admin.index',compact('reports'));
    }
    public function update(Request $request, ContentReport $report) {
        $data=$request->validate([
            'status'=>['required',Rule::in(['under_review','resolved','dismissed'])],
            'moderator_note'=>['nullable','string','max:3000']
        ]);
        $report->update($data+['reviewed_by'=>Auth::id(),'reviewed_at'=>now()]);
        return back()->with('status','Report updated.');
    }
}
