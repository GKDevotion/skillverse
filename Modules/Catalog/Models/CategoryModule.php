<?php
namespace Modules\Catalog\Models;
use Illuminate\Database\Eloquent\Model;
class CategoryModule extends Model {
 protected $fillable=['category_id','module_key','label','is_enabled','sort_order','settings'];
 protected function casts(): array { return ['is_enabled'=>'boolean','settings'=>'array','sort_order'=>'integer']; }
 public function category() { return $this->belongsTo(Category::class); }
}
