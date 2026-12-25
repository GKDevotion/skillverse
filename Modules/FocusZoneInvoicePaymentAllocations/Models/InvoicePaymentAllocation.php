<?php
namespace Modules\FocusZoneInvoicePaymentAllocations\Models;
use Illuminate\Database\Eloquent\Model;
class InvoicePaymentAllocation extends Model {
    protected $table='focus_zone_invoice_payment_allocations';
    protected $fillable=['user_id','invoice_id','payment_id','allocated_amount'];
    protected $casts=['allocated_amount'=>'decimal:2'];
}
