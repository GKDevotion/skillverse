<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacySubprocessorChanges extends Model
{
    protected $table = 'privacy_subprocessor_changes';

    protected $fillable = ['user_id', 'title', 'reference_code', 'status', 'due_date', 'notes'];

    protected $casts = ['due_date' => 'date'];
}
