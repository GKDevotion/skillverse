<?php

namespace Modules\Referrals\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Referrals\Models\Referral;
use Modules\Referrals\Models\ReferralCode;

class ReferralService
{
    public function codeFor(int $userId): ReferralCode
    {
        $existing = ReferralCode::where('user_id', $userId)->first();
        if ($existing) return $existing;

        do {
            $code = strtoupper(Str::random(10));
        } while (ReferralCode::where('code', $code)->exists());

        return ReferralCode::create(['user_id' => $userId, 'code' => $code]);
    }

    public function registerReferral(int $newUserId, string $code): Referral
    {
        return DB::transaction(function () use ($newUserId, $code) {
            $referralCode = ReferralCode::where('code', strtoupper(trim($code)))->lockForUpdate()->first();

            if (!$referralCode) {
                throw ValidationException::withMessages(['referral_code' => 'This referral code is invalid.']);
            }
            if ((int) $referralCode->user_id === $newUserId) {
                throw ValidationException::withMessages(['referral_code' => 'You cannot use your own referral code.']);
            }
            if (Referral::where('referred_user_id', $newUserId)->exists()) {
                throw ValidationException::withMessages(['referral_code' => 'A referral is already associated with this account.']);
            }

            return Referral::create([
                'referrer_id' => $referralCode->user_id,
                'referred_user_id' => $newUserId,
                'referral_code' => $referralCode->code,
                'status' => 'pending',
            ]);
        });
    }

    /**
     * Call from trusted backend only after email verification and first verified
     * course completion. Points are recorded through the existing ledger.
     */
    public function qualify(int $referredUserId, int $points = 100): ?Referral
    {
        return DB::transaction(function () use ($referredUserId, $points) {
            $referral = Referral::where('referred_user_id', $referredUserId)
                ->lockForUpdate()->first();

            if (!$referral || $referral->status === 'qualified') return $referral;

            $referral->update([
                'status' => 'qualified',
                'qualified_at' => now(),
                'reward_points' => $points,
            ]);

            // Integrate the existing Gamification PointsService here.
            // Do not insert directly into point_transactions: its schema and
            // service signature must match the installed Package 09 version.
            return $referral->fresh();
        });
    }
}
