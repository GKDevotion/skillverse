<?php

namespace Modules\InstructorBookings\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\InstructorAvailability\Models\AvailabilitySlot;
use Modules\SessionFeedback\Models\SessionFeedback;

class SessionBooking extends Model
{
    protected $table = 'instructor_session_bookings';

    protected $fillable = [
        'availability_slot_id', 'learner_id', 'status',
        'learner_message', 'instructor_response', 'responded_at',
    ];

    protected $casts = ['responded_at' => 'datetime'];

    public function feedback()
    {
        return $this->hasOne(SessionFeedback::class, 'booking_id');
    }

    public function slot()
    {
        return $this->belongsTo(AvailabilitySlot::class, 'availability_slot_id');
    }
}
