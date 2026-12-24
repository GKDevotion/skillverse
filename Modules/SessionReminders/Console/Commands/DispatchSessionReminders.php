<?php
namespace Modules\SessionReminders\Console\Commands;
use Illuminate\Console\Command;
use Modules\SessionReminders\Services\SessionReminderService;
class DispatchSessionReminders extends Command
{
    protected $signature = 'skillverse:dispatch-session-reminders {--limit=100}';
    protected $description = 'Send due in-app instructor session reminders.';
    public function handle(SessionReminderService $service): int
    {
        $count = $service->dispatchDue((int)$this->option('limit'));
        $this->info("Dispatched {$count} session reminder(s).");
        return self::SUCCESS;
    }
}
