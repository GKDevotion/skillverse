<?php

namespace Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Modules\Identity\Models\UserSocialAccount;

class SocialAuthController extends Controller
{
    private function provider(string $provider): string
    {
        abort_unless(in_array($provider, ['google', 'github'], true), 404);
        return $provider;
    }

    public function redirect(string $provider)
    {
        return Socialite::driver($this->provider($provider))->redirect();
    }

    public function callback(string $provider)
    {
        $provider = $this->provider($provider);
        $socialUser = Socialite::driver($provider)->user();

        abort_unless($socialUser->getEmail(), 422, 'The social account did not provide an email address.');

        $user = DB::transaction(function () use ($provider, $socialUser) {
            $account = UserSocialAccount::where('provider', $provider)
                ->where('provider_user_id', $socialUser->getId())->first();

            if ($account) return $account->user;

            $user = User::where('email', $socialUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $socialUser->getName() ?: $socialUser->getNickname() ?: 'SkillVerse User',
                    'email' => $socialUser->getEmail(),
                    'password' => bcrypt(Str::random(48)),
                    'email_verified_at' => now(),
                    'status' => 'active',
                ]);
                $user->profile()->create(['display_name' => $user->name]);
            }

            $user->socialAccounts()->create([
                'provider' => $provider,
                'provider_user_id' => $socialUser->getId(),
                'provider_email' => $socialUser->getEmail(),
            ]);

            return $user;
        });

        abort_unless($user->status === 'active', 403, 'This account is currently unavailable.');

        Auth::login($user, true);
        request()->session()->regenerate();

        return redirect()->intended(route('student.dashboard'));
    }
}
