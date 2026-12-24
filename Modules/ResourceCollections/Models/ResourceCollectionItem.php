<?php

namespace Modules\ResourceCollections\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceCollectionItem extends Model
{
    protected $fillable = ['collection_id', 'resource_type', 'resource_id', 'label', 'sort_order'];
}
