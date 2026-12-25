<?php
namespace Modules\FocusZoneSupplierInvoiceHistory\Models;
use Illuminate\Database\Eloquent\Model;
class SupplierInvoiceHistory extends Model {
    protected $table='focus_zone_supplier_invoice_history';
    protected $fillable=['user_id','invoice_id','old_status','new_status','note','changed_at'];
    protected $casts=['changed_at'=>'datetime'];
}
