<?php

namespace Modules\Gamification\Models;

use Illuminate\Database\Eloquent\Model;

class PointTransaction extends Model
{
    protected $fillable = ['user_id','points','source_type','source_reference','description'];
    public function user() { return $this->belongsTo(\App\Models\User::class); }
}
