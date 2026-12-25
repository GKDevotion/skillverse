<?php

namespace Modules\FocusZoneDisputeArchiveActivity\Services;

use Modules\FocusZoneDisputeArchive\Models\StatementDisputeArchive;
use Modules\FocusZoneDisputeArchiveActivity\Models\DisputeArchiveActivity;

class DisputeArchiveActivityLogger
{
    public function record(StatementDisputeArchive $archive, string $action, ?string $note = null): DisputeArchiveActivity
    {
        return DisputeArchiveActivity::create([
            'user_id' => $archive->user_id,
            'archive_id' => $archive->id,
            'dispute_id' => $archive->dispute_id,
            'action' => $action,
            'reason' => $archive->archive_reason,
            'note' => $note,
            'occurred_at' => now(),
        ]);
    }
}
