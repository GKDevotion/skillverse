<?php

namespace Modules\InstructorMessaging\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class InstructorMessage extends Model
{
    protected $fillable = ['conversation_id', 'sender_id', 'body', 'read_at'];

    protected $casts = ['read_at' => 'datetime'];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
