<?php
namespace Modules\ZoneChecklist\Models;
use Illuminate\Database\Eloquent\Model;
class ZoneChecklistItem extends Model
{
    protected $table = 'zone_checklist_items';
    protected $fillable = ['user_id', 'focus_zone_id', 'label', 'check_group', 'is_essential', 'is_active', 'sort_order'];
    protected $casts = ['is_essential' => 'boolean', 'is_active' => 'boolean'];
}
