<?php
namespace Modules\CurriculumExport\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
class ApprovedCurriculumExportController extends Controller
{
 public function index(){ $drafts=DB::table('curriculum_drafts')->where('status','approved')->orderByDesc('reviewed_at')->paginate(20); return view('curriculum-export::index',compact('drafts')); }
 public function download(int $draftId): StreamedResponse {
  $draft=DB::table('curriculum_drafts')->where('id',$draftId)->where('status','approved')->first(); abort_unless($draft,404);
  $sections=DB::table('curriculum_draft_sections')->where('curriculum_draft_id',$draftId)->orderBy('sort_order')->orderBy('id')->get();
  $payload=['format'=>'skillverse-curriculum-v1','exported_at'=>now()->toIso8601String(),'source'=>'approved_curriculum_draft','curriculum'=>['id'=>$draft->id,'title'=>$draft->title,'slug'=>$draft->slug,'summary'=>$draft->summary,'level'=>$draft->level,'reviewed_at'=>$draft->reviewed_at,'sections'=>$sections->map(function($section){return ['title'=>$section->title,'sort_order'=>$section->sort_order,'lessons'=>DB::table('curriculum_draft_lessons')->where('section_id',$section->id)->orderBy('sort_order')->orderBy('id')->get(['title','summary','content_type','content','duration_minutes','sort_order'])->toArray()];})->toArray()]];
  $filename='skillverse-approved-curriculum-'.$draft->id.'.json';
  return response()->streamDownload(function() use($payload){echo json_encode($payload,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_INVALID_UTF8_SUBSTITUTE);},$filename,['Content-Type'=>'application/json; charset=UTF-8']);
 }
}
