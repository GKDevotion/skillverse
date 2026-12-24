<?php
namespace Modules\Communications\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Communications\Models\UserNotificationPreference;
class NotificationPreferenceController extends Controller {
 public function edit(Request $request) {
  $preferences=UserNotificationPreference::firstOrCreate(['user_id'=>$request->user()->id]);
  return view('communications::preferences',compact('preferences'));
 }
 public function update(Request $request) {
  $data=$request->validate([
   'email_product_updates'=>['sometimes','boolean'],
   'email_learning_reminders'=>['sometimes','boolean'],
   'email_community_activity'=>['sometimes','boolean']
  ]);
  UserNotificationPreference::updateOrCreate(['user_id'=>$request->user()->id],[
   'email_product_updates'=>$request->boolean('email_product_updates'),
   'email_learning_reminders'=>$request->boolean('email_learning_reminders'),
   'email_community_activity'=>$request->boolean('email_community_activity')
  ]);
  return back()->with('status','Email preferences saved.');
 }
}
