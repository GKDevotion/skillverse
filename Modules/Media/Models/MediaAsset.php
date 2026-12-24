<?php

namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MediaAsset extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uploaded_by','disk','path','original_name','mime_type','size_bytes','visibility',
    ];

    public function uploader()
    {
        return $this->belongsTo(\App\Models\User::class, 'uploaded_by');
    }

    public function getUrlAttribute(): ?string
    {
        return $this->visibility === 'public' ? \Illuminate\Support\Facades\Storage::disk($this->disk)->url($this->path) : null;
    }

    public function getSizeLabelAttribute(): string
    {
        $size = (float) $this->size_bytes;
        foreach (['B','KB','MB','GB'] as $unit) {
            if ($size < 1024 || $unit === 'GB') return round($size, 1) . ' ' . $unit;
            $size /= 1024;
        }
        return $size . ' B';
    }
}
