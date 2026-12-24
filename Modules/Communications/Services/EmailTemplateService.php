<?php
namespace Modules\Communications\Services;
use Illuminate\Support\Facades\Mail;
use Modules\Communications\Models\EmailTemplate;
use Modules\Communications\Models\UserNotificationPreference;
class EmailTemplateService {
 /**
  * Variables are escaped before replacement. Template HTML itself is trusted
  * administrator-authored content and must be permission-protected.
  */
 public function send(string $key, string $email, array $variables=[]): bool {
  $template=EmailTemplate::where('key',$key)->where('is_active',true)->first();
  if(!$template) return false;
  $safe=[];
  foreach($variables as $name=>$value) {
   $safe['{{'.$name.'}}']=e((string)$value);
  }
  $subject=strtr($template->subject,$safe);
  $html=strtr($template->html_body,$safe);
  Mail::html($html,function($message) use ($email,$subject){ $message->to($email)->subject($subject); });
  return true;
 }
 public function allows(int $userId,string $category): bool {
  $preference=UserNotificationPreference::firstOrCreate(['user_id'=>$userId]);
  $column=match($category){
   'product_updates'=>'email_product_updates',
   'learning_reminders'=>'email_learning_reminders',
   'community_activity'=>'email_community_activity',
   default=>null
  };
  return $column ? (bool)$preference->{$column} : false;
 }
}
