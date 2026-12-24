<?php
namespace Modules\SessionFollowUp\Models;
use Illuminate\Database\Eloquent\Model;
class SessionFollowUpResource extends Model
{
    protected $table = 'session_follow_up_resources';
    protected $fillable = ['booking_id','instructor_id','title','description','resource_url','is_visible'];
    protected $casts = ['is_visible' => 'boolean'];
}
