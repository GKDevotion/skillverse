<?php
namespace Modules\ContentViews\Models;

use Illuminate\Database\Eloquent\Model;

class ContentViewEvent extends Model
{
    protected $table = 'content_view_events';
    protected $fillable = ['user_id', 'content_type', 'content_id', 'viewed_at'];
    protected $casts = ['viewed_at' => 'datetime'];
}
