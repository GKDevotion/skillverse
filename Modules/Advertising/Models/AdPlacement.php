<?php
namespace Modules\Advertising\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class AdPlacement extends Model
{
    protected $fillable = ['name', 'code', 'description', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function creatives(): HasMany { return $this->hasMany(AdCreative::class, 'placement_id'); }
}
