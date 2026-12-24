<?php
namespace Modules\Catalog\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Category extends Model {
 use SoftDeletes;
 protected $fillable=['name','slug','short_description','description','icon','thumbnail_path','sort_order','is_active'];
 protected function casts(): array { return ['is_active'=>'boolean','sort_order'=>'integer']; }
 public function subcategories(): HasMany { return $this->hasMany(Subcategory::class)->orderBy('sort_order'); }
 public function topics(): HasMany { return $this->hasMany(Topic::class)->orderBy('sort_order'); }
 public function modules(): HasMany { return $this->hasMany(CategoryModule::class)->orderBy('sort_order'); }
 public function interestedUsers() { return $this->belongsToMany(\App\Models\User::class,'user_interests')->withPivot('preferred_level')->withTimestamps(); }
}
