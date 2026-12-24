<?php

namespace Modules\Referrals\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Referral extends Model
{
    protected $fillable = [
        'referrer_id', 'referred_user_id', 'referral_code',
        'status', 'qualified_at', 'reward_points',
    ];

    protected $casts = ['qualified_at' => 'datetime'];

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'referrer_id');
    }

    public function referredUser(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'referred_user_id');
    }
}
