<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LearningResourceAttributionRecord extends Model
{
    use SoftDeletes;

    protected $table = 'learning_resource_attribution_records';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'due_date', 'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}
