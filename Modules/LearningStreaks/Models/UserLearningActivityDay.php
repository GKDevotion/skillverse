<?php
namespace Modules\LearningStreaks\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class UserLearningActivityDay extends Model
{
 protected $table='user_learning_activity_days'; protected $fillable=['user_id','activity_date','activity_count','source_type']; protected $casts=['activity_date'=>'date','activity_count'=>'integer'];
 public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
}
