<?php
namespace Modules\SessionPreparation\Models;
use Illuminate\Database\Eloquent\Model;
class SessionPreparationItem extends Model
{
    protected $table = 'session_preparation_items';
    protected $fillable = ['booking_id','instructor_id','learner_id','title','instructions','is_completed','completed_at'];
    protected $casts = ['is_completed'=>'boolean','completed_at'=>'datetime'];
}
