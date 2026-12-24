<?php

namespace Modules\InstructorDashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\InstructorAvailability\Models\AvailabilitySlot;
use Modules\InstructorBookings\Models\SessionBooking;

class InstructorDashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $base = SessionBooking::query()->whereHas('slot', fn ($q) => $q->where('instructor_id', $userId));

        $stats = [
            'pending' => (clone $base)->where('status', 'pending')->count(),
            'approved' => (clone $base)->where('status', 'approved')->count(),
            'completed' => (clone $base)->where('status', 'completed')->count(),
            'cancelled' => (clone $base)->where('status', 'cancelled')->count(),
            'upcoming_slots' => AvailabilitySlot::where('instructor_id', $userId)
                ->where('status', 'open')->where('starts_at', '>', now())->count(),
        ];

        $recentBookings = (clone $base)->with('slot')->latest()->limit(8)->get();

        return view('instructor-dashboard::index', compact('stats', 'recentBookings'));
    }
}
