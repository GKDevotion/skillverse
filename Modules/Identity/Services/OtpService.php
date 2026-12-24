<?php

namespace Modules\Identity\Services;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Modules\Identity\Models\OtpVerification;

class OtpService
{
    public function send(string $phone): void
    {
        $code = (string) random_int(100000, 999999);

        OtpVerification::where('phone', $phone)->whereNull('consumed_at')->delete();

        OtpVerification::create([
            'phone' => $phone,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes((int) config('identity.otp_expiry_minutes', 5)),
        ]);

        $endpoint = config('identity.sms_endpoint');
        $token = config('identity.sms_token');

        if ($endpoint && $token) {
            Http::withToken($token)->timeout(10)->post($endpoint, [
                'to' => $phone,
                'message' => "Your SkillVerse verification code is {$code}. It expires in 5 minutes.",
            ])->throw();

            return;
        }

        if (app()->environment('local', 'testing')) {
            Log::info('SkillVerse development OTP', ['phone' => $phone, 'code' => $code]);
            return;
        }

        throw new \RuntimeException('SMS delivery is not configured. Configure the SMS endpoint and token before enabling OTP in production.');
    }

    public function verify(string $phone, string $code): bool
    {
        $record = OtpVerification::where('phone', $phone)
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if (!$record || $record->expires_at->isPast() || $record->attempts >= 5) {
            throw ValidationException::withMessages(['otp' => 'The code is invalid or has expired.']);
        }

        $record->increment('attempts');

        if (!Hash::check($code, $record->code_hash)) {
            throw ValidationException::withMessages(['otp' => 'The code is incorrect.']);
        }

        $record->update(['consumed_at' => now()]);

        return true;
    }
}
