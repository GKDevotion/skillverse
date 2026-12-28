<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyProcessorInstructions extends Model
{
    protected $table = 'privacy_processor_instructions';

    protected $fillable = ['user_id', 'title', 'reference_code', 'status', 'due_date', 'notes'];

    protected $casts = ['due_date' => 'date'];
}
