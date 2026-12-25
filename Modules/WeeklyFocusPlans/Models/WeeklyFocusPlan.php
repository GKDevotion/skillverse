<?php
namespace Modules\WeeklyFocusPlans\Models;
use Illuminate\Database\Eloquent\Model;
class WeeklyFocusPlan extends Model {protected $fillable=['user_id','weekday','target_minutes'];}