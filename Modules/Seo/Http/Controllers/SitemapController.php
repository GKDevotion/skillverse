<?php
namespace Modules\Seo\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class SitemapController extends Controller {
 public function index() {
  $urls=[];
  // Use only tables/columns that exist; adjust route paths if your slugs differ.
  if(Schema::hasTable('courses') && Schema::hasColumn('courses','slug')) {
   $courses=DB::table('courses')->select('slug','updated_at')->where('status','published')->get();
   foreach($courses as $row) $urls[]=['loc'=>url('/courses/'.$row->slug),'lastmod'=>$row->updated_at];
  }
  if(Schema::hasTable('articles') && Schema::hasColumn('articles','slug')) {
   $articles=DB::table('articles')->select('slug','updated_at')->where('status','published')->get();
   foreach($articles as $row) $urls[]=['loc'=>url('/articles/'.$row->slug),'lastmod'=>$row->updated_at];
  }
  return response()->view('seo::sitemap',['urls'=>$urls])->header('Content-Type','application/xml; charset=UTF-8');
 }
}
