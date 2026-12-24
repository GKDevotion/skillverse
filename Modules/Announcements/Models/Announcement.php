<?php

namespace Modules\Announcements\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Announcement extends Model
{
    protected $fillable = ['title','summary','body','audience','status','starts_at','ends_at','created_by'];
    protected $casts = ['starts_at'=>'datetime','ends_at'=>'datetime'];

    public function reads(): HasMany
    {
        return $this->hasMany(AnnouncementRead::class);
    }

    public function scopeVisible($query)
    {
        return $query->where('status','published')
            ->where(fn($q) => $q->whereNull('starts_at')->orWhere('starts_at','<=',now()))
            ->where(fn($q) => $q->whereNull('ends_at')->orWhere('ends_at','>=',now()));
    }
}
