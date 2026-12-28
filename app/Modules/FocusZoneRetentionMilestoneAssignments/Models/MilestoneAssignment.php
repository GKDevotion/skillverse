<?php
namespace App\Modules\FocusZoneRetentionMilestoneAssignments\Models;
use Illuminate\Database\Eloquent\Model;
class MilestoneAssignment extends Model
{
    protected $table = 'focus_zone_retention_milestone_assignments';
    protected $guarded = ['id'];
    protected $casts = ['recorded_on' => 'date'];
}
