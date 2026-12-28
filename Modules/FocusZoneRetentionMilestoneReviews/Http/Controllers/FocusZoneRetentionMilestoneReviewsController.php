<?php
namespace Modules\FocusZoneRetentionMilestoneReviews\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneRetentionMilestoneReviews\Models\RetentionMilestoneReview;
class FocusZoneRetentionMilestoneReviewsController extends Controller {
 public function index(Request $r) {
  $uid=(int)$r->user()->id;
  $milestones=DB::table('focus_zone_retention_action_milestones')->where('user_id',$uid)->orderBy('milestone_title')->get();
  $reviews=RetentionMilestoneReview::where('user_id',$uid)->latest()->paginate(20);
  return view('focus-zone-retention-milestone-reviews::index',compact('milestones','reviews'));
 }
 public function store(Request $r) {
  $d=$r->validate(['milestone_id'=>['required','integer'],'review_outcome'=>['required','in:approved,needs_changes,rejected'],'review_notes'=>['nullable','string','max:5000'],'reviewed_on'=>['required','date']]);
  $uid=(int)$r->user()->id;
  abort_unless(DB::table('focus_zone_retention_action_milestones')->where('id',$d['milestone_id'])->where('user_id',$uid)->exists(),404);
  RetentionMilestoneReview::create($d+['user_id'=>$uid]); return back()->with('success','Review outcome recorded.');
 }
 public function destroy(Request $r, RetentionMilestoneReview $review) {
  abort_unless((int)$review->user_id===(int)$r->user()->id,404); $review->delete(); return back()->with('success','Review deleted.');
 }
}