<?php
namespace Modules\LearningStreaks\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\LearningStreaks\Services\LearningStreakService;
use Modules\LearningStreaks\Models\UserLearningActivityDay;

class LearningStreakController extends Controller
{
    public function record(Request $request, LearningStreakService $service)
    {
        $data = $request->validate(['source_type' => ['nullable','string','max:40']]);
        $service->record((int)$request->user()->id, $data['source_type'] ?? null);
        return response()->json(['success' => true, 'summary' => $service->summary((int)$request->user()->id)]);
    }
    public function history(Request $request, LearningStreakService $service)
    {
        $days = UserLearningActivityDay::where('user_id', $request->user()->id)->latest('activity_date')->paginate(30);
        return view('learningstreaks::history', ['days' => $days, 'summary' => $service->summary((int)$request->user()->id)]);
    }
}
