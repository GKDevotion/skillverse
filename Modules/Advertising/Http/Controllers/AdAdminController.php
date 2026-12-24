<?php
namespace Modules\Advertising\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Advertising\Models\AdCampaign;
use Modules\Advertising\Models\AdCreative;
use Modules\Advertising\Models\AdPlacement;
use Modules\Advertising\Services\AdService;
class AdAdminController extends Controller
{
    public function index()
    {
        $campaigns = AdCampaign::withCount('creatives')->latest()->paginate(20);
        $placements = AdPlacement::orderBy('name')->get();
        return view('advertising::admin.index', compact('campaigns', 'placements'));
    }

    public function storePlacement(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'alpha_dash', 'max:80', 'unique:ad_placements,code'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
        AdPlacement::create($data);
        return back()->with('success', 'Ad placement created.');
    }

    public function storeCampaign(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'advertiser' => ['nullable', 'string', 'max:191'],
            'status' => ['required', Rule::in(['draft', 'active', 'paused', 'completed'])],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);
        AdCampaign::create($data);
        return back()->with('success', 'Campaign created.');
    }

    public function storeCreative(Request $request, AdService $service)
    {
        $data = $request->validate([
            'campaign_id' => ['required', 'exists:ad_campaigns,id'],
            'placement_id' => ['required', 'exists:ad_placements,id'],
            'headline' => ['required', 'string', 'max:191'],
            'body' => ['nullable', 'string', 'max:3000'],
            'destination_url' => ['required', 'url', 'max:2048'],
            'label' => ['required', 'string', 'max:40'],
        ]);
        abort_unless($service->validateDestination($data['destination_url']), 422, 'Use a valid HTTP or HTTPS destination.');
        AdCreative::create($data);
        return back()->with('success', 'Ad creative created.');
    }
}
