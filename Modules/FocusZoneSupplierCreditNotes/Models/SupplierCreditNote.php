<?php
namespace Modules\FocusZoneSupplierCreditNotes\Models;
use Illuminate\Database\Eloquent\Model;
class SupplierCreditNote extends Model {
    protected $table='focus_zone_supplier_credit_notes';
    protected $fillable=['user_id','invoice_id','credit_note_number','supplier_name','credit_date','credit_total','currency','reason','status','note'];
    protected $casts=['credit_date'=>'date','credit_total'=>'decimal:2'];
}
