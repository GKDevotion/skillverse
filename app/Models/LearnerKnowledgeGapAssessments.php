<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class LearnerKnowledgeGapAssessments extends Model {
 use SoftDeletes;
 protected $table='learner_knowledge_gap_assessments';
 protected $fillable=['user_id','title','reference','status','due_date','notes'];
 protected $casts=['due_date'=>'date'];
 public function user() { return $this->belongsTo(User::class); }
}
