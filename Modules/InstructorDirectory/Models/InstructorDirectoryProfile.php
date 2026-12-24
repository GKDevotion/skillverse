<?php

namespace Modules\InstructorDirectory\Models;

use Illuminate\Database\Eloquent\Model;

class InstructorDirectoryProfile extends Model
{
    protected $table = 'instructor_profiles';

    protected $fillable = [
        'user_id', 'public_name', 'headline', 'bio', 'expertise',
        'website_url', 'status',
    ];
}
