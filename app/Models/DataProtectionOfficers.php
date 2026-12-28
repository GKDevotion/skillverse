<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataProtectionOfficers extends Model
{
    protected $table = 'data_protection_officers';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'due_date', 'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}
