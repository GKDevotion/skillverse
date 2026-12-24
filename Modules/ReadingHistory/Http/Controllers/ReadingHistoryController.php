<?php
namespace Modules\ReadingHistory\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\ContentViews\Models\ContentViewEvent;

class ReadingHistoryController extends Controller
{
    public function index(Request $request)
    {
        $views = ContentViewEvent::query()->where('user_id', $request->user()->id)
            ->orderByDesc('viewed_at')->paginate(25);
        return view('readinghistory::index', compact('views'));
    }
}
