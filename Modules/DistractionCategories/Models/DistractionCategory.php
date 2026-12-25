<?php
namespace Modules\DistractionCategories\Models;
use Illuminate\Database\Eloquent\Model;
class DistractionCategory extends Model {
    protected $table='distraction_categories';
    protected $fillable=['user_id','name','color'];
}
