<?php
namespace Modules\FocusZoneDisputeSlaInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
use Modules\FocusZoneDisputeSlaReminders\Models\DisputeSlaReminder;
class DisputeSlaInsightsController extends Controller {
 public function index(){
  $base=StatementDispute::where('user_id',auth()->id());
  $active=(clone $base)->whereNotIn('status',['resolved','closed']);
  $total=(clone $base)->count();$activeCount=(clone $active)->count();
  $responseLate=(clone $active)->whereNotNull('response_due_at')->where('response_due_at','<',now())->count();
  $resolutionLate=(clone $active)->whereNotNull('resolution_due_at')->where('resolution_due_at','<',now())->count();
  $byPriority=(clone $base)->select('sla_priority',DB::raw('COUNT(*) as total'))->groupBy('sla_priority')->get();
  $reminders=DisputeSlaReminder::where('user_id',auth()->id())->select('status',DB::raw('COUNT(*) as total'))->groupBy('status')->get();
  return view('focuszonedisputeslainsights::index',compact('total','activeCount','responseLate','resolutionLate','byPriority','reminders'));
 }
}
