<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContentPublicationApprovalRecord extends Model
{
    use SoftDeletes;

    protected $table = 'content_publication_approval_records';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'due_date', 'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}
