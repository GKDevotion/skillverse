<?php

namespace Modules\PrivacyExports\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\PrivacyRequests\Models\PrivacyRequest;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivacyRequestExportController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        $userId = $request->user()->id;
        $filename = 'skillverse-privacy-requests-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($userId) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Request ID', 'Type', 'Status', 'Details', 'Submitted At', 'Reviewed At', 'Response']);

            PrivacyRequest::where('user_id', $userId)
                ->orderBy('id')
                ->chunk(200, function ($rows) use ($out) {
                    foreach ($rows as $row) {
                        fputcsv($out, [
                            $row->id,
                            $row->request_type,
                            $row->status,
                            $row->details,
                            optional($row->created_at)->toISOString(),
                            optional($row->reviewed_at)->toISOString(),
                            $row->admin_response,
                        ]);
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
