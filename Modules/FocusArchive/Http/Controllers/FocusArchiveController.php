<?php
namespace Modules\FocusArchive\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\StudyFocus\Models\StudyFocusSession;
class FocusArchiveController extends Controller {
    public function index(Request $request) {
        $data=$request->validate([
            'from'=>'nullable|date',
            'to'=>'nullable|date|after_or_equal:from',
            'q'=>'nullable|string|max:100'
        ]);
        $query=StudyFocusSession::query()->where('user_id',$request->user()->id);
        if(!empty($data['from'])) $query->whereDate('created_at','>=',$data['from']);
        if(!empty($data['to'])) $query->whereDate('created_at','<=',$data['to']);
        if(!empty($data['q']) && is_numeric($data['q'])) $query->where('completed_minutes',(int)$data['q']);
        $sessions=(clone $query)->latest('created_at')->paginate(20)->withQueryString();
        $total=(clone $query)->sum('completed_minutes');
        return view('focusarchive::index',compact('sessions','total','data'));
    }
}
