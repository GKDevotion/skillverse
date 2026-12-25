<?php
namespace Modules\FocusZoneSupplierInvoices\Models;
use Illuminate\Database\Eloquent\Model;

class SupplierInvoice extends Model
{
    protected $table = 'focus_zone_supplier_invoices';
    protected $fillable = ['user_id','purchase_order_id','invoice_number','supplier_name','invoice_date','due_date','invoice_total','currency','status','note'];
    protected $casts = ['invoice_date'=>'date','due_date'=>'date','invoice_total'=>'decimal:2'];
}
