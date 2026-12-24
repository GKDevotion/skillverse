<?php

namespace Modules\Challenges\Models;

use Illuminate\Database\Eloquent\Model;

class DailyChallenge extends Model
{
    protected $fillable = ['title','slug','description','challenge_type','points_reward','available_from','available_until','is_active'];
    protected $casts = ['available_from' => 'date','available_until' => 'date','is_active' => 'boolean'];

    public function completions() { return $this->hasMany(ChallengeCompletion::class, 'challenge_id'); }
}
