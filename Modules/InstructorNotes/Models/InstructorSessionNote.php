<?php
namespace Modules\InstructorNotes\Models;
use Illuminate\Database\Eloquent\Model;
class InstructorSessionNote extends Model
{
    protected $table = 'instructor_session_notes';
    protected $fillable = ['booking_id','instructor_id','notes','learner_visible'];
    protected $casts = ['learner_visible' => 'boolean'];
}
