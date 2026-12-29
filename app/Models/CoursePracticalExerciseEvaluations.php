<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class CoursePracticalExerciseEvaluations extends Model {
 use SoftDeletes;
 protected $table='course_practical_exercise_evaluations';
 protected $fillable=['user_id','title','reference','status','due_date','notes'];
 protected $casts=['due_date'=>'date'];
 public function user() { return $this->belongsTo(User::class); }
}
