<?php
namespace Modules\LearningStreaks\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\LearningStreaks\Services\WeeklyLearningSummaryService;
class WeeklyLearningSummaryController extends Controller
{
 public function __invoke(Request $request, WeeklyLearningSummaryService $service) { return view('learningstreaks::weekly-summary',['summary'=>$service->forUser((int)$request->user()->id)]); }
}
