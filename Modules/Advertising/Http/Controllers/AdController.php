<?php
namespace Modules\Advertising\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Advertising\Models\AdCreative;
use Modules\Advertising\Services\AdService;
class AdController extends Controller
{
    public function trackImpression(Request $request, AdCreative $creative, AdService $service)
    {
        abort_unless($creative->is_active, 404);
        $service->recordEvent($creative, 'impression', $request->user()?->id, $request->input('path'));
        return response()->noContent();
    }

    public function click(Request $request, AdCreative $creative, AdService $service)
    {
        abort_unless($creative->is_active && $creative->campaign?->status === 'active', 404);
        abort_unless($service->validateDestination($creative->destination_url), 404);
        $service->recordEvent($creative, 'click', $request->user()?->id, $request->input('path'));
        return redirect()->away($creative->destination_url);
    }
}
