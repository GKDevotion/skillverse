<?php
namespace Modules\FocusZoneRetentionMilestoneReviews\Models;
use Illuminate\Database\Eloquent\Model;
class RetentionMilestoneReview extends Model {
 protected $table='focus_zone_retention_milestone_reviews';
 protected $fillable=['user_id','milestone_id','review_outcome','review_notes','reviewed_on'];
 protected $casts=['reviewed_on'=>'date'];
}