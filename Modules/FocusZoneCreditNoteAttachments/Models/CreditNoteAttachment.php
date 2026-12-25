<?php
namespace Modules\FocusZoneCreditNoteAttachments\Models;
use Illuminate\Database\Eloquent\Model;
class CreditNoteAttachment extends Model {
 protected $table='focus_zone_credit_note_attachments';
 protected $fillable=['user_id','credit_note_id','original_name','stored_path','mime_type','file_size'];
}
