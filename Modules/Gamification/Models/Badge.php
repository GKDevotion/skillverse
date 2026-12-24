<?php

namespace Modules\Gamification\Models;

use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    protected $fillable = ['name','slug','description','icon','points_threshold','is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function users() { return $this->belongsToMany(\App\Models\User::class, 'user_badges')->withTimestamps()->withPivot('awarded_at'); }
}
