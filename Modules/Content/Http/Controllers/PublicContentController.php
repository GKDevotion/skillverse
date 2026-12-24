<?php

namespace Modules\Content\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Content\Models\ContentItem;

class PublicContentController extends Controller
{
    public function index(Request $request)
    {
        $items = ContentItem::published()
            ->with(['author:id,name', 'category:id,name,slug'])
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->string('q') . '%'))
            ->when($request->filled('category'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->string('category'))))
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('content.public.index', compact('items'));
    }

    public function show(string $slug)
    {
        $item = ContentItem::published()->with(['author:id,name', 'category:id,name,slug'])
            ->where('slug', $slug)->firstOrFail();

        return view('content.public.show', compact('item'));
    }
}
