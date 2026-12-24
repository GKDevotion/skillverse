<?php

namespace Modules\ResourceCollections\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResourceCollection extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'name', 'description', 'is_public'];

    protected $casts = ['is_public' => 'boolean'];

    public function items()
    {
        return $this->hasMany(ResourceCollectionItem::class, 'collection_id')->orderBy('sort_order');
    }
}
