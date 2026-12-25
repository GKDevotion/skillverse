<?php

namespace Modules\FocusZoneDisputeArchiveExport\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Modules\FocusZoneDisputeArchive\Models\StatementDisputeArchive;

class DisputeArchiveExportController extends Controller
{
    public function export(Request $request): StreamedResponse
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:archived,restored,all'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'reason' => ['nullable', 'string', 'max:32'],
        ]);

        $query = StatementDisputeArchive::query()
            ->where('user_id', auth()->id())
            ->orderByDesc('archived_at');

        if (($filters['status'] ?? 'all') === 'archived') $query->whereNull('restored_at');
        if (($filters['status'] ?? 'all') === 'restored') $query->whereNotNull('restored_at');
        if (!empty($filters['from'])) $query->whereDate('archived_at', '>=', $filters['from']);
        if (!empty($filters['to'])) $query->whereDate('archived_at', '<=', $filters['to']);
        if (!empty($filters['reason'])) $query->where('archive_reason', $filters['reason']);

        $filename = 'skillverse-dispute-archive-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Dispute ID', 'Archive Reason', 'Archive Note', 'Archived At', 'Restored At', 'Archive State']);

            $query->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $row) {
                    fputcsv($out, [
                        $row->dispute_id,
                        $row->archive_reason,
                        $row->archive_note,
                        $row->archived_at?->toDateTimeString(),
                        $row->restored_at?->toDateTimeString(),
                        $row->restored_at ? 'restored' : 'archived',
                    ]);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
