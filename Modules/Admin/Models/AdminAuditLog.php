<?php
namespace Modules\Admin\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class AdminAuditLog extends Model
{
    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'metadata', 'ip_hash'];
    protected $casts = ['metadata' => 'array'];
    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
}
