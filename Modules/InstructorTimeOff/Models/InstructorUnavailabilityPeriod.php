<?php
namespace Modules\InstructorTimeOff\Models;
use Illuminate\Database\Eloquent\Model;
class InstructorUnavailabilityPeriod extends Model
{
    protected $table = 'instructor_unavailability_periods';
    protected $fillable = ['instructor_id','starts_at','ends_at','reason'];
    protected $casts = ['starts_at'=>'datetime','ends_at'=>'datetime'];
}
