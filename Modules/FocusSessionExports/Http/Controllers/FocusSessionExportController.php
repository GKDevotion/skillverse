<?php
namespace Modules\FocusSessionExports\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\StudyFocus\Models\StudyFocusSession;
class FocusSessionExportController extends Controller {
 public function __invoke(Request $request){
  $userId=$request->user()->id;
  $from=$request->query('from');$to=$request->query('to');
  $request->validate(['from'=>['nullable','date'],'to'=>['nullable','date','after_or_equal:from']]);
  $query=StudyFocusSession::where('user_id',$userId)->orderBy('created_at');
  if($from)$query->whereDate('created_at','>=',$from);
  if($to)$query->whereDate('created_at','<=',$to);
  $rows=$query->get(['id','completed_minutes','created_at']);
  $filename='skillverse-focus-sessions-'.now()->format('Ymd-His').'.csv';
  return response()->streamDownload(function()use($rows){$out=fopen('php://output','w');fputcsv($out,['Session ID','Completed minutes','Recorded at']);foreach($rows as $row)fputcsv($out,[$row->id,$row->completed_minutes,$row->created_at]);fclose($out);},$filename,['Content-Type'=>'text/csv; charset=UTF-8']);
 }
}