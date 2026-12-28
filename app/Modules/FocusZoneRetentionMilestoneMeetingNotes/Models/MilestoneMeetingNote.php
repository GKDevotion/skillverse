<?php
namespace App\Modules\FocusZoneRetentionMilestoneMeetingNotes\Models;
use Illuminate\Database\Eloquent\Model;
class MilestoneMeetingNote extends Model
{
    protected $table = 'focus_zone_retention_milestone_meeting_notes';
    protected $guarded = ['id'];
    protected $casts = ['recorded_on' => 'date'];
}
