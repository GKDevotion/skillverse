<?php

namespace Modules\FocusZonePurchaseOrderPayments\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderPayment extends Model
{
    protected $table = 'focus_zone_purchase_order_payments';

    protected $fillable = ['user_id', 'purchase_order_id', 'amount', 'currency', 'payment_method', 'reference_number', 'paid_on', 'note'];

    protected $casts = ['amount' => 'decimal:2', 'paid_on' => 'date'];
}
