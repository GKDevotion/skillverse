<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrivacyRequestRetentionComplianceCheck extends Model
{
    protected $table = 'privacy_request_retention_compliance_checks';
    protected $fillable = ['user_id', 'title', 'reference_code', 'status', 'due_date', 'notes'];
    protected $casts = ['due_date' => 'date'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
