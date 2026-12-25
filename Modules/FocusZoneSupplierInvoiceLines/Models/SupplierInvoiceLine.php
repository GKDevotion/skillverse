<?php
namespace Modules\FocusZoneSupplierInvoiceLines\Models;
use Illuminate\Database\Eloquent\Model;
class SupplierInvoiceLine extends Model {
    protected $table='focus_zone_supplier_invoice_lines';
    protected $fillable=['user_id','invoice_id','description','quantity','unit','unit_price','line_total','sort_order'];
    protected $casts=['quantity'=>'decimal:3','unit_price'=>'decimal:2','line_total'=>'decimal:2'];
}
