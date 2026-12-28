<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyTrainingAssessments extends Model
{
    protected $table = 'privacy_training_assessments';

    protected $fillable = ['user_id', 'title', 'reference_code', 'status', 'due_date', 'notes'];

    protected $casts = ['due_date' => 'date'];
}
