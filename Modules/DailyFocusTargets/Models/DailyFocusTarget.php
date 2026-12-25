<?php
namespace Modules\DailyFocusTargets\Models; use Illuminate\Database\Eloquent\Model;
class DailyFocusTarget extends Model {protected $fillable=['user_id','target_minutes','target_date'];protected $casts=['target_date'=>'date'];}