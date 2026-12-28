<?php

namespace Modules\FocusZoneRetentionActionDependencies\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionActionDependency extends Model
{
    protected $table = 'focus_zone_retention_action_dependencies';

    protected $fillable = [
        'user_id', 'action_id', 'depends_on_action_id', 'dependency_note', 'status',
    ];
}
