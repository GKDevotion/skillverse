<?php

namespace Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Identity\Services\OtpService;

class OtpController extends Controller
{
    public function show() { return view('auth.otp-login'); }

    public function send(Request $request, OtpService $otp): RedirectResponse
    {
        $data = $request->validate(['phone' => ['required', 'string', 'max:30', 'regex:/^\\+?[0-9]{8,15}$/']]);
        abort_unless(User::where('phone', $data['phone'])->exists(), 422, 'No account is registered with this phone number.');

        $otp->send($data['phone']);

        return back()->with('otp_sent', 'If your account is eligible, a verification code has been sent.');
    }

    public function verify(Request $request, OtpService $otp): RedirectResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'otp' => ['required', 'digits:6'],
        ]);

        $otp->verify($data['phone'], $data['otp']);
        $user = User::where('phone', $data['phone'])->where('status', 'active')->firstOrFail();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('student.dashboard'));
    }
}
