<?php
namespace Modules\Seo\Models;
use Illuminate\Database\Eloquent\Model;
class SeoMetadata extends Model {
 protected $fillable=['entity_type','entity_id','meta_title','meta_description','canonical_url','robots'];
}
