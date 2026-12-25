<?php
namespace Modules\FocusMilestones\Models;
use Illuminate\Database\Eloquent\Model;
class FocusMilestone extends Model {
    protected $table = 'focus_milestones';
    protected $fillable = ['user_id','title','description','target_minutes','starts_on','ends_on','is_completed'];
    protected $casts = ['starts_on'=>'date','ends_on'=>'date','is_completed'=>'boolean'];
}
