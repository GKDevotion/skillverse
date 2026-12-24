<?php

namespace Modules\Projects\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningProjectFile extends Model
{
    protected $fillable = ['learning_project_id', 'disk', 'path', 'original_name', 'mime_type', 'size_bytes'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(LearningProject::class, 'learning_project_id');
    }
}
