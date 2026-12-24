<?php

namespace Modules\ResourceCollections\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\ResourceCollections\Models\ResourceCollection;
use Modules\ResourceCollections\Models\ResourceCollectionItem;

class ResourceCollectionController extends Controller
{
    public function index(Request $request)
    {
        $collections = ResourceCollection::with('items')
            ->where('user_id', $request->user()->id)->latest()->paginate(12);

        return view('resource-collections::index', compact('collections'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $request->user()->resourceCollections()->create($data);
        return back()->with('success', 'Collection created.');
    }

    public function addItem(Request $request, ResourceCollection $collection)
    {
        abort_unless((int) $collection->user_id === (int) $request->user()->id, 404);

        $data = $request->validate([
            'resource_type' => ['required', Rule::in(['course', 'article', 'event', 'challenge'])],
            'resource_id' => ['required', 'integer', 'min:1'],
            'label' => ['nullable', 'string', 'max:180'],
        ]);

        ResourceCollectionItem::firstOrCreate(
            ['collection_id' => $collection->id, 'resource_type' => $data['resource_type'], 'resource_id' => $data['resource_id']],
            ['label' => $data['label'] ?? null]
        );

        return back()->with('success', 'Resource added to collection.');
    }

    public function destroy(Request $request, ResourceCollection $collection)
    {
        abort_unless((int) $collection->user_id === (int) $request->user()->id, 404);
        $collection->delete();
        return back()->with('success', 'Collection deleted.');
    }
}
