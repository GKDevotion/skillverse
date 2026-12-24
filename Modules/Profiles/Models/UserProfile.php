<?php
namespace Modules\Profiles\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class UserProfile extends Model
{
    protected $fillable = ['user_id', 'display_name', 'headline', 'bio', 'website_url', 'location_label', 'is_public'];
    protected $casts = ['is_public' => 'boolean'];
    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
}
