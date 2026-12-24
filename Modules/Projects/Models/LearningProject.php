<?php

namespace Modules\Projects\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LearningProject extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'title', 'slug', 'summary', 'description', 'project_url',
        'repository_url', 'status', 'is_public', 'reviewed_at', 'reviewed_by',
    ];

    protected $casts = ['is_public' => 'boolean', 'reviewed_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(LearningProjectFile::class);
    }
}
