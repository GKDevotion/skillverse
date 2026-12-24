<?php
namespace Modules\SessionReminders\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
class SessionReminderNotification extends Notification
{
    use Queueable;
    public function __construct(private object $booking, private object $reminder) {}
    public function via(object $notifiable): array { return ['database']; }
    public function toDatabase(object $notifiable): array
    {
        return [
            'type'=>'instructor_session_reminder',
            'booking_id'=>$this->booking->id,
            'reminder_key'=>$this->reminder->reminder_key,
            'message'=>'You have an instructor session coming up.',
        ];
    }
}
