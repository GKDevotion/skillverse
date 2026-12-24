<?php

namespace Modules\InstructorMessaging\Models;

use Illuminate\Database\Eloquent\Model;

class InstructorConversation extends Model
{
    protected $fillable = ['learner_id', 'instructor_id', 'subject', 'status', 'last_message_at'];
    protected $casts = ['last_message_at' => 'datetime'];

    public function messages()
    {
        return $this->hasMany(InstructorMessage::class, 'conversation_id');
    }
}
