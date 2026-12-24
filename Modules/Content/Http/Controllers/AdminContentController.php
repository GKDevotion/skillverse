<?php

namespace Modules\Content\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Modules\Content\Models\ContentItem;
use Modules\Catalog\Models\Category;

class AdminContentController extends Controller
{
    public function index(Request $request)
    {
        $items = ContentItem::with('author:id,name', 'category:id,name')
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->string('q') . '%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when(!auth()->user()->hasAnyRole(['Admin', 'Super Admin']), fn ($q) => $q->where('author_id', auth()->id()))
            ->latest()->paginate(15)->withQueryString();

        return view('content.admin.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get(['id', 'name']);
        return view('content.admin.form', ['item' => new ContentItem(), 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['author_id'] = auth()->id();
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title']);
        if ($data['status'] === 'published') {
            abort_unless(auth()->user()->can('publish content') || auth()->user()->hasAnyRole(['Admin', 'Super Admin']), 403);
            $data['published_at'] = now();
        }
        ContentItem::create($data);
        return redirect()->route('admin.content.index')->with('success', 'Content created.');
    }

    public function edit(ContentItem $content)
    {
        $this->authorizeOwner($content);
        $categories = Category::orderBy('name')->get(['id', 'name']);
        return view('content.admin.form', ['item' => $content, 'categories' => $categories]);
    }

    public function update(Request $request, ContentItem $content)
    {
        $this->authorizeOwner($content);
        $data = $this->validated($request, $content);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title'], $content->id);
        if ($data['status'] === 'published') {
            abort_unless(auth()->user()->can('publish content') || auth()->user()->hasAnyRole(['Admin', 'Super Admin']), 403);
            $data['published_at'] = $content->published_at ?: now();
        } else {
            $data['published_at'] = null;
        }
        $content->update($data);
        return redirect()->route('admin.content.index')->with('success', 'Content updated.');
    }

    public function destroy(ContentItem $content)
    {
        $this->authorizeOwner($content);
        $content->delete();
        return back()->with('success', 'Content moved to trash.');
    }

    private function validated(Request $request, ?ContentItem $item = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'slug' => ['nullable', 'string', 'max:191', Rule::unique('content_items', 'slug')->ignore($item?->id)],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'type' => ['required', Rule::in(['article', 'lesson', 'resource', 'video'])],
            'status' => ['required', Rule::in(['draft', 'review', 'published', 'archived'])],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string'],
            'reading_minutes' => ['nullable', 'integer', 'min:0', 'max:600'],
        ]);
    }

    private function uniqueSlug(string $value, ?int $ignore = null): string
    {
        $base = Str::slug($value) ?: 'content';
        $slug = Str::limit($base, 170, '');
        $i = 1;
        while (ContentItem::withTrashed()->where('slug', $slug)->when($ignore, fn ($q) => $q->where('id', '!=', $ignore))->exists()) {
            $slug = Str::limit($base, 170, '') . '-' . $i++;
        }
        return $slug;
    }

    private function authorizeOwner(ContentItem $content): void
    {
        abort_unless($content->author_id === auth()->id() || auth()->user()->hasAnyRole(['Admin', 'Super Admin']), 403);
    }
}
