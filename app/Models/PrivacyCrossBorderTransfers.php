<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyCrossBorderTransfers extends Model
{
    protected $table = 'privacy_cross_border_transfers';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'due_date', 'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}
