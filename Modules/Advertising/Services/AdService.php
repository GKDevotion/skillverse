<?php
namespace Modules\Advertising\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Modules\Advertising\Models\AdPlacement;
use Modules\Advertising\Models\AdCreative;
use Modules\Advertising\Models\AdCampaign;
class AdService
{
    public function activeCreative(string $placementCode): ?AdCreative
    {
        return AdCreative::query()->with('campaign')
            ->where('is_active', true)
            ->whereHas('placement', fn ($q) => $q->where('code', $placementCode)->where('is_active', true))
            ->whereHas('campaign', function ($q) {
                $q->where('status', 'active')
                  ->where(fn ($d) => $d->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
                  ->where(fn ($d) => $d->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
            })->inRandomOrder()->first();
    }

    public function recordEvent(AdCreative $creative, string $type, ?int $userId, ?string $path): void
    {
        if (!in_array($type, ['impression', 'click'], true)) return;
        DB::table('ad_events')->insert([
            'creative_id' => $creative->id,
            'event_type' => $type,
            'user_id' => $userId,
            'session_hash' => request()->hasSession() ? hash('sha256', (string) request()->session()->getId()) : null,
            'page_path' => $path ? Str::limit($path, 500, '') : null,
            'event_date' => now()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function validateDestination(string $url): bool
    {
        $valid = Validator::make(['url' => $url], ['url' => ['required', 'url', 'max:2048']])->passes();
        return $valid && in_array(parse_url($url, PHP_URL_SCHEME), ['https', 'http'], true);
    }
}
