<?php
namespace Modules\ZoneChecklist\Models;
use Illuminate\Database\Eloquent\Model;
class ZoneChecklistCompletion extends Model
{
    protected $table = 'zone_checklist_completions';
    protected $fillable = ['user_id', 'zone_checklist_item_id', 'completed_on'];
    protected $casts = ['completed_on' => 'date'];
}
