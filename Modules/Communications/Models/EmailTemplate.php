<?php
namespace Modules\Communications\Models;
use Illuminate\Database\Eloquent\Model;
class EmailTemplate extends Model {
 protected $fillable=['key','subject','html_body','is_active'];
 protected $casts=['is_active'=>'boolean'];
}
