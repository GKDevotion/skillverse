<?php
namespace Modules\Search\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class SearchController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'in:all,courses,articles'],
        ]);
        $term = trim($data['q'] ?? '');
        $type = $data['type'] ?? 'all';
        $courses = collect();
        $articles = collect();

        if ($term !== '' && in_array($type, ['all', 'courses'], true) && Schema::hasTable('courses')) {
            $courses = DB::table('courses')
                ->where('status', 'published')
                ->where(function ($query) use ($term) {
                    $query->where('title', 'like', '%'.$term.'%')
                        ->orWhere('summary', 'like', '%'.$term.'%');
                })->orderByDesc('created_at')->limit(30)->get();
        }
        if ($term !== '' && in_array($type, ['all', 'articles'], true) && Schema::hasTable('articles')) {
            $articles = DB::table('articles')
                ->where('status', 'published')
                ->where(function ($query) use ($term) {
                    $query->where('title', 'like', '%'.$term.'%')
                        ->orWhere('excerpt', 'like', '%'.$term.'%');
                })->orderByDesc('published_at')->limit(30)->get();
        }

        return view('search::index', compact('term', 'type', 'courses', 'articles'));
    }
}
