<?php

namespace Modules\Community\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommunityTopic extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'title', 'slug', 'body', 'status', 'is_pinned', 'views_count'];

    protected $casts = ['is_pinned' => 'boolean', 'views_count' => 'integer'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(CommunityReply::class, 'topic_id');
    }
}
