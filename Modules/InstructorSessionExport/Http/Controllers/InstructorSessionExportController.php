<?php
namespace Modules\InstructorSessionExport\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
class InstructorSessionExportController extends Controller
{
    public function download(Request $request): StreamedResponse
    {
        $userId = $request->user()->id;
        $from = $request->query('from');
        $to = $request->query('to');
        $validated = validator(['from'=>$from,'to'=>$to], [
            'from'=>['nullable','date'],
            'to'=>['nullable','date','after_or_equal:from'],
        ])->validate();

        $query = DB::table('instructor_session_bookings')
            ->where('instructor_id',$userId)
            ->orderBy('created_at');
        if (!empty($validated['from'])) $query->whereDate('created_at','>=',$validated['from']);
        if (!empty($validated['to'])) $query->whereDate('created_at','<=',$validated['to']);

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output','w');
            // Export only operational fields; never include private notes, contact
            // details, meeting URLs, check-in codes, or learner email addresses.
            fputcsv($out,['Booking ID','Learner ID','Status','Created At','Session Start','Session End','Checked In At']);
            $query->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $row) {
                    fputcsv($out,[
                        $row->id,
                        $row->learner_id ?? '',
                        $row->status ?? '',
                        $row->created_at ?? '',
                        $row->starts_at ?? '',
                        $row->ends_at ?? '',
                        $row->checked_in_at ?? '',
                    ]);
                }
            });
            fclose($out);
        }, 'my-session-bookings.csv', ['Content-Type'=>'text/csv; charset=UTF-8']);
    }
}
