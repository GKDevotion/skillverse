<?php
namespace Modules\FocusZoneStatementDisputeEvidence\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
use Modules\FocusZoneStatementDisputeEvidence\Models\StatementDisputeEvidence;
class StatementDisputeEvidenceController extends Controller {
 private function owned(StatementDispute $case):void{abort_unless((int)$case->user_id===(int)auth()->id(),404);}
 public function index(StatementDispute $case){$this->owned($case);$files=StatementDisputeEvidence::where('user_id',auth()->id())->where('dispute_id',$case->id)->latest()->get();return view('focuszonestatementdisputeevidence::index',compact('case','files'));}
 public function store(Request $request,StatementDispute $case){$this->owned($case);$request->validate(['evidence'=>['required','file','mimes:pdf,jpg,jpeg,png','max:10240']]);$file=$request->file('evidence');$path=$file->store('private/statement-disputes/'.auth()->id().'/'.$case->id,'local');StatementDisputeEvidence::create(['user_id'=>auth()->id(),'dispute_id'=>$case->id,'original_name'=>substr($file->getClientOriginalName(),0,190),'stored_path'=>$path,'mime_type'=>$file->getMimeType()?:'application/octet-stream','file_size'=>$file->getSize()]);return back()->with('success','Evidence uploaded.');}
 public function download(StatementDispute $case,StatementDisputeEvidence $evidence){$this->owned($case);abort_unless((int)$evidence->user_id===(int)auth()->id()&&(int)$evidence->dispute_id===(int)$case->id,404);abort_unless(Storage::disk('local')->exists($evidence->stored_path),404);return Storage::disk('local')->download($evidence->stored_path,$evidence->original_name);}
 public function destroy(StatementDispute $case,StatementDisputeEvidence $evidence){$this->owned($case);abort_unless((int)$evidence->user_id===(int)auth()->id()&&(int)$evidence->dispute_id===(int)$case->id,404);Storage::disk('local')->delete($evidence->stored_path);$evidence->delete();return back()->with('success','Evidence deleted.');}
}
