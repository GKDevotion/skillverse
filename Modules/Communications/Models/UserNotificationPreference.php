<?php
namespace Modules\Communications\Models;
use Illuminate\Database\Eloquent\Model;
class UserNotificationPreference extends Model {
 protected $fillable=['user_id','email_product_updates','email_learning_reminders','email_community_activity'];
 protected $casts=['email_product_updates'=>'boolean','email_learning_reminders'=>'boolean','email_community_activity'=>'boolean'];
}
