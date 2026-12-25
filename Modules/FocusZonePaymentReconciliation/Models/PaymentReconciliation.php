<?php
namespace Modules\FocusZonePaymentReconciliation\Models;
use Illuminate\Database\Eloquent\Model;

class PaymentReconciliation extends Model
{
    protected $table = 'focus_zone_payment_reconciliations';
    protected $fillable = ['user_id','payment_id','reconciliation_status','statement_reference','statement_date','note','reviewed_at'];
    protected $casts = ['statement_date'=>'date','reviewed_at'=>'datetime'];
}
