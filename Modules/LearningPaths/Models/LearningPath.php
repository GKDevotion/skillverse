<?php

namespace Modules\LearningPaths\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LearningPath extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'level', 'is_published', 'created_by'];

    protected $casts = ['is_published' => 'boolean'];

    public function items(): HasMany
    {
        return $this->hasMany(LearningPathItem::class)->orderBy('sort_order');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(UserLearningPath::class);
    }
}
