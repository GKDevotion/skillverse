<?php

namespace Modules\ConsentExports\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Privacy\Models\PrivacyConsentEvent;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ConsentEventExportController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        $userId = $request->user()->id;
        $filename = 'skillverse-consent-history-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($userId) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'Event ID', 'Consent Version', 'Essential', 'Analytics',
                'Advertising', 'Personalization', 'Source', 'Consented At', 'Withdrawn At',
            ]);

            PrivacyConsentEvent::where('user_id', $userId)
                ->orderBy('id')
                ->chunk(200, function ($rows) use ($out) {
                    foreach ($rows as $row) {
                        fputcsv($out, [
                            $row->id,
                            $row->consent_version,
                            $row->essential ? 'yes' : 'no',
                            $row->analytics ? 'yes' : 'no',
                            $row->advertising ? 'yes' : 'no',
                            $row->personalization ? 'yes' : 'no',
                            $row->source,
                            optional($row->consented_at)->toISOString(),
                            optional($row->withdrawn_at)->toISOString(),
                        ]);
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
