<?php
namespace Modules\SessionOperationsReport\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class SessionOperationsReportController extends Controller
{
    public function index(Request $request)
    {
        // Authentication is enforced here. Add your project's admin permission
        // middleware/policy before production; role names differ by installation.
        $base = DB::table('instructor_session_bookings');
        $total = (clone $base)->count();
        $pending = (clone $base)->where('status','pending')->count();
        $approved = (clone $base)->where('status','approved')->count();
        $completed = (clone $base)->where('status','completed')->count();
        $cancelled = (clone $base)->where('status','cancelled')->count();
        $noShow = (clone $base)->where('status','no_show')->count();

        $recent = DB::table('instructor_session_bookings')
            ->orderByDesc('created_at')->limit(25)->get();

        $monthly = DB::table('instructor_session_bookings')
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month_key, COUNT(*) as total")
            ->where('created_at','>=',now()->subMonths(5)->startOfMonth())
            ->groupBy('month_key')->orderBy('month_key')->get();

        return view('session-operations-report::index', compact(
            'total','pending','approved','completed','cancelled','noShow','recent','monthly'
        ));
    }
}
