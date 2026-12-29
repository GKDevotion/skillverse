<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class LearningSessionAppliedUnderstandingReviews extends Model {
 use SoftDeletes;
 protected $table='learning_session_applied_understanding_reviews';
 protected $fillable=['user_id','title','review_notes','rating','status','reviewed_at'];
 protected $casts=['rating'=>'integer','reviewed_at'=>'datetime'];
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
