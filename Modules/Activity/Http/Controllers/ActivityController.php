<?php

namespace Modules\Activity\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Activity\Models\UserActivityEvent;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $activities = UserActivityEvent::where('user_id', $request->user()->id)
            ->latest()->paginate(25);

        return view('activity::index', compact('activities'));
    }
}
