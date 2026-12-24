<?php
namespace Modules\Moderation\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Moderation\Models\ContentReport;
class ReportController extends Controller {
    public function store(Request $request) {
        $data = $request->validate([
            'target_type'=>['required','in:article,discussion,reply,course'],
            'target_id'=>['required','integer','min:1'],
            'reason'=>['required','in:spam,harassment,misinformation,copyright,inappropriate,other'],
            'details'=>['nullable','string','max:3000'],
        ]);
        ContentReport::create($data + ['reporter_id'=>$request->user()->id]);
        return back()->with('status','Your report has been submitted for moderation.');
    }
}
