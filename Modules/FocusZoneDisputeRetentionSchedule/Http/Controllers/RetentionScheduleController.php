<?php
namespace Modules\FocusZoneDisputeRetentionSchedule\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneDisputeRetentionAssignments\Models\DisputeRetentionAssignment;
class RetentionScheduleController extends Controller{
 public function index(){
  $assignments=DisputeRetentionAssignment::with('policy')->where('user_id',auth()->id())->get();
  $ids=$assignments->pluck('archive_id')->all();
  $archives=$ids?DB::table('focus_zone_dispute_archives')->where('user_id',auth()->id())->whereIn('id',$ids)->get()->keyBy('id'):collect();
  $holdIds=$ids?DB::table('focus_zone_dispute_legal_holds')->where('user_id',auth()->id())->whereIn('archive_id',$ids)->where('status','active')->whereNull('released_at')->pluck('archive_id')->flip():collect();
  $rows=$assignments->map(function($a)use($archives,$holdIds){
   $archive=$archives->get($a->archive_id);$policy=$a->policy;if(!$archive||!$policy)return null;
   $expiry=Carbon::parse($archive->created_at)->addDays((int)$policy->retention_days);
   $last=DB::table('focus_zone_dispute_retention_reviews')->where('user_id',auth()->id())->where('archive_id',$a->archive_id)->latest('reviewed_at')->value('reviewed_at');
   $base=$last?Carbon::parse($last):$a->assigned_at;$next=$base->copy()->addDays((int)$policy->review_interval_days);
   return (object)['archive_id'=>$a->archive_id,'policy_name'=>$policy->name,'expiry_date'=>$expiry,'next_review'=>$next,'is_overdue'=>$next->isPast(),'is_expiring'=>$expiry->between(now(),now()->copy()->addDays(30)),'has_legal_hold'=>$holdIds->has($a->archive_id)];
  })->filter()->values();
  $summary=['total'=>$rows->count(),'overdue'=>$rows->where('is_overdue',true)->count(),'upcoming'=>$rows->where('is_overdue',false)->count(),'expiring'=>$rows->where('is_expiring',true)->count(),'legal_holds'=>$rows->where('has_legal_hold',true)->count()];
  return view('focus-zone-retention-schedule.index',compact('rows','summary'));
 }
}
