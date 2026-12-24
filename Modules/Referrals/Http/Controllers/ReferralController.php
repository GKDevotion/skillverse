<?php

namespace Modules\Referrals\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Referrals\Models\Referral;
use Modules\Referrals\Services\ReferralService;

class ReferralController extends Controller
{
    public function index(Request $request, ReferralService $service)
    {
        $code = $service->codeFor($request->user()->id);
        $referrals = Referral::where('referrer_id', $request->user()->id)
            ->latest()->paginate(15);

        return view('referrals::index', compact('code', 'referrals'));
    }
}
