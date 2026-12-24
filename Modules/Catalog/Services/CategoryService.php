<?php
namespace Modules\Catalog\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Catalog\Models\Category;
class CategoryService {
 public function create(array $data): Category { return DB::transaction(function() use($data) {
  $data['slug']=$this->uniqueSlug($data['slug']??$data['name']); return Category::create($data);
 }); }
 public function update(Category $category,array $data): Category { return DB::transaction(function() use($category,$data) {
  if(isset($data['slug']) && $data['slug']!==$category->slug) $data['slug']=$this->uniqueSlug($data['slug'],$category->id);
  $category->update($data); return $category->refresh();
 }); }
 private function uniqueSlug(string $value,?int $ignoreId=null): string {
  $base=Str::slug($value)?:'category'; $slug=$base; $n=2;
  while(Category::withTrashed()->where('slug',$slug)->when($ignoreId,fn($q)=>$q->where('id','!=',$ignoreId))->exists()) $slug=$base.'-'.$n++;
  return $slug;
 }
}
