<?php

namespace Modules\Challenges\Models;

use Illuminate\Database\Eloquent\Model;

class ChallengeCompletion extends Model
{
    protected $fillable = ['challenge_id','user_id','completed_at'];
    protected $casts = ['completed_at' => 'datetime'];
    public function challenge() { return $this->belongsTo(DailyChallenge::class, 'challenge_id'); }
}
