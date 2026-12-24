<?php
namespace Modules\Catalog\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Topic extends Model {
 use SoftDeletes;
 protected $fillable=['category_id','subcategory_id','name','slug','short_description','sort_order','is_active'];
 protected function casts(): array { return ['is_active'=>'boolean','sort_order'=>'integer']; }
 public function category() { return $this->belongsTo(Category::class); }
 public function subcategory() { return $this->belongsTo(Subcategory::class); }
}
