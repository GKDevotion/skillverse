<?php
namespace Modules\FocusZoneCreditNoteApplications\Models;
use Illuminate\Database\Eloquent\Model;
class CreditNoteApplication extends Model {
    protected $table='focus_zone_credit_note_applications';
    protected $fillable=['user_id','credit_note_id','invoice_id','applied_amount'];
    protected $casts=['applied_amount'=>'decimal:2'];
}
