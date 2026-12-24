<?php
namespace Modules\ContentViews\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\ContentViews\Services\ContentViewService;

class ContentViewController extends Controller
{
    public function store(Request $request, ContentViewService $service)
    {
        $data = $request->validate(['type' => 'required|string|max:40', 'content_id' => 'required|integer|min:1']);
        $recorded = $service->record($request->user()?->id, $data['type'], (int) $data['content_id']);
        return response()->json(['recorded' => $recorded], 202);
    }
}
