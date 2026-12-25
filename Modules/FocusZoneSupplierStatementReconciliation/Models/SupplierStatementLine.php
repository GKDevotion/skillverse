<?php
namespace Modules\FocusZoneSupplierStatementReconciliation\Models;
use Illuminate\Database\Eloquent\Model;
class SupplierStatementLine extends Model {
 protected $table='focus_zone_supplier_statement_lines';
 protected $fillable=['user_id','supplier_name','reference_number','statement_date','entry_type','debit_amount','credit_amount','currency','description','invoice_id','match_status'];
 protected $casts=['statement_date'=>'date','debit_amount'=>'decimal:2','credit_amount'=>'decimal:2'];
}
