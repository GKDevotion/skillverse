<?php
namespace Modules\FocusZoneSuppliers\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZoneSupplier extends Model {
 protected $table='focus_zone_suppliers';
 protected $fillable=['user_id','supplier_name','contact_name','email','phone','website','notes','is_active'];
 protected $casts=['is_active'=>'boolean'];
}
