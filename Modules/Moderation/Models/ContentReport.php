<?php
namespace Modules\Moderation\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class ContentReport extends Model {
    protected $fillable = ['reporter_id','target_type','target_id','reason','details','status','reviewed_by','moderator_note','reviewed_at'];
    protected $casts = ['reviewed_at'=>'datetime'];
    public function reporter(): BelongsTo { return $this->belongsTo(\App\Models\User::class,'reporter_id'); }
    public function reviewer(): BelongsTo { return $this->belongsTo(\App\Models\User::class,'reviewed_by'); }
}
