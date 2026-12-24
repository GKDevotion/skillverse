<?php
namespace Modules\SessionReminders\Models;
use Illuminate\Database\Eloquent\Model;
class SessionReminder extends Model
{
    protected $table = 'session_reminders';
    protected $fillable = ['booking_id','recipient_id','reminder_key','send_at','status','sent_at','error_message'];
    protected $casts = ['send_at'=>'datetime','sent_at'=>'datetime'];
}
