<?php

namespace Modules\FocusZonePurchaseOrderStatusHistory\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderStatusHistory extends Model
{
    protected $table = 'focus_zone_purchase_order_status_history';

    protected $fillable = [
        'user_id', 'purchase_order_id', 'old_status', 'new_status', 'reason', 'changed_at',
    ];

    protected $casts = ['changed_at' => 'datetime'];
}
