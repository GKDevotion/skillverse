<?php
namespace Modules\Recommendations\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Recommendations\Services\RecommendationService;
class RecommendationController extends Controller
{
    public function index(Request $request, RecommendationService $service)
    {
        $items = $service->forUser($request->user()->id);
        return view('recommendations::index', compact('items'));
    }

    public function updatePreference(Request $request)
    {
        $data = $request->validate(['personalization_enabled' => ['required', 'boolean']]);
        DB::table('user_recommendation_preferences')->updateOrInsert(
            ['user_id' => $request->user()->id],
            ['personalization_enabled' => $data['personalization_enabled'], 'updated_at' => now(), 'created_at' => now()]
        );
        return back()->with('success', 'Recommendation preference updated.');
    }
}
