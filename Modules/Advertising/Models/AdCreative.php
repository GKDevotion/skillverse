<?php
namespace Modules\Advertising\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class AdCreative extends Model
{
    protected $fillable = ['campaign_id', 'placement_id', 'headline', 'body', 'image_path', 'destination_url', 'label', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function campaign(): BelongsTo { return $this->belongsTo(AdCampaign::class, 'campaign_id'); }
    public function placement(): BelongsTo { return $this->belongsTo(AdPlacement::class, 'placement_id'); }
}
