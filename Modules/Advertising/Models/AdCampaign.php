<?php
namespace Modules\Advertising\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class AdCampaign extends Model
{
    protected $fillable = ['name', 'advertiser', 'status', 'starts_at', 'ends_at', 'impression_limit', 'click_limit'];
    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];
    public function creatives(): HasMany { return $this->hasMany(AdCreative::class, 'campaign_id'); }
}
