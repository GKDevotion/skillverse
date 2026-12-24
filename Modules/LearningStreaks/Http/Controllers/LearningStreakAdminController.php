<?php
namespace Modules\LearningStreaks\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\LearningStreaks\Models\UserLearningActivityDay;
class LearningStreakAdminController extends Controller
{
 public function index(Request $request)
 {
  $data=$request->validate(['from'=>['nullable','date'],'to'=>['nullable','date','after_or_equal:from']]);
  $query=UserLearningActivityDay::query(); if(!empty($data['from'])) $query->whereDate('activity_date','>=',$data['from']); if(!empty($data['to'])) $query->whereDate('activity_date','<=',$data['to']);
  $totals=(clone $query)->selectRaw('COUNT(*) as active_user_days, COUNT(DISTINCT user_id) as active_users, COALESCE(SUM(activity_count),0) as activities')->first();
  $daily=(clone $query)->selectRaw('activity_date, COUNT(DISTINCT user_id) as active_users, SUM(activity_count) as activities')->groupBy('activity_date')->orderByDesc('activity_date')->limit(31)->get();
  $top=(clone $query)->selectRaw('user_id, COUNT(*) as active_days, SUM(activity_count) as activities')->groupBy('user_id')->orderByDesc('active_days')->limit(20)->with('user:id,name')->get();
  return view('learningstreaks::admin-insights',compact('totals','daily','top','data'));
 }
}
