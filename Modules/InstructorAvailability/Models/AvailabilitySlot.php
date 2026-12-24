<?php

namespace Modules\InstructorAvailability\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\InstructorBookings\Models\SessionBooking;

class AvailabilitySlot extends Model
{
    protected $table = 'instructor_availability_slots';

    protected $fillable = [
        'instructor_id', 'starts_at', 'ends_at', 'capacity',
        'meeting_type', 'meeting_url', 'status', 'instructor_note',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'capacity' => 'integer',
    ];

    public function bookings()
    {
        return $this->hasMany(SessionBooking::class, 'availability_slot_id');
    }
}
