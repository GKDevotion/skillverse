<?php
namespace Modules\SessionRescheduling\Models;
use Illuminate\Database\Eloquent\Model;
class SessionRescheduleRequest extends Model
{
    protected $table = 'session_reschedule_requests';
    protected $fillable = ['booking_id','requester_id','proposed_starts_at','proposed_ends_at','reason','status','response_note','responded_at'];
    protected $casts = ['proposed_starts_at'=>'datetime','proposed_ends_at'=>'datetime','responded_at'=>'datetime'];
}
