<?php
namespace Modules\Admin\Models;
use Illuminate\Database\Eloquent\Model;
class PlatformSetting extends Model
{
    protected $fillable = ['setting_key', 'setting_value', 'value_type', 'is_public'];
    protected $casts = ['is_public' => 'boolean'];
    public static function value(string $key, mixed $default = null): mixed
    {
        $setting = static::where('setting_key', $key)->first();
        if (!$setting) return $default;
        return match ($setting->value_type) {
            'boolean' => filter_var($setting->setting_value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $setting->setting_value,
            'json' => json_decode($setting->setting_value ?? 'null', true),
            default => $setting->setting_value,
        };
    }
}
