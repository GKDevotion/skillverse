<?php
namespace Modules\SessionReminders\Services;
use Illuminate\Support\Facades\DB;
use Modules\SessionReminders\Models\SessionReminder;
class SessionReminderService
{
    public function scheduleForBooking(int $bookingId, int $learnerId, int $instructorId, string $startsAt): void
    {
        $start = \Illuminate\Support\Carbon::parse($startsAt);
        foreach ([['24h',$start->copy()->subDay()],['1h',$start->copy()->subHour()]] as [$key,$sendAt]) {
            foreach ([$learnerId,$instructorId] as $recipientId) {
                SessionReminder::firstOrCreate(
                    ['booking_id'=>$bookingId,'recipient_id'=>$recipientId,'reminder_key'=>$key],
                    ['send_at'=>$sendAt,'status'=>'pending']
                );
            }
        }
    }

    public function dispatchDue(int $limit = 100): int
    {
        $due = SessionReminder::where('status','pending')->where('send_at','<=',now())
            ->orderBy('send_at')->limit(max(1,min($limit,500)))->get();
        $sent = 0;
        foreach ($due as $reminder) {
            DB::transaction(function () use ($reminder, &$sent) {
                $locked = SessionReminder::whereKey($reminder->id)->lockForUpdate()->first();
                if (!$locked || $locked->status !== 'pending') return;
                $booking = DB::table('instructor_session_bookings')->where('id',$locked->booking_id)->first();
                if (!$booking || !in_array($booking->status,['approved'],true)) {
                    $locked->update(['status'=>'cancelled']);
                    return;
                }
                $user = \App\Models\User::find($locked->recipient_id);
                if (!$user) {
                    $locked->update(['status'=>'failed','error_message'=>'Recipient account not found.']);
                    return;
                }
                try {
                    $user->notify(new \Modules\SessionReminders\Notifications\SessionReminderNotification($booking, $locked));
                    $locked->update(['status'=>'sent','sent_at'=>now(),'error_message'=>null]);
                    $sent++;
                } catch (\Throwable $e) {
                    report($e);
                    $locked->update(['status'=>'failed','error_message'=>'Notification delivery failed.']);
                }
            });
        }
        return $sent;
    }
}
