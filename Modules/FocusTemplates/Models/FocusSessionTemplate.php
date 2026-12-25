<?php
namespace Modules\FocusTemplates\Models;
use Illuminate\Database\Eloquent\Model;
class FocusSessionTemplate extends Model {protected $fillable=['user_id','name','purpose','duration_minutes'];}