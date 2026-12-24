<?php

namespace Modules\Media\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\Media\Models\MediaAsset;

class MediaLibraryController extends Controller
{
    public function index(Request $request)
    {
        $assets = MediaAsset::with('uploader:id,name')
            ->when($request->filled('q'), fn ($q) => $q->where('original_name', 'like', '%' . $request->string('q') . '%'))
            ->latest()->paginate(20)->withQueryString();
        return view('media.admin.index', compact('assets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'files' => ['required','array','max:10'],
            'files.*' => ['required','file','max:10240','mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,xls,xlsx,ppt,pptx'],
            'visibility' => ['required','in:public,private'],
        ]);

        foreach ($validated['files'] as $file) {
            $disk = $validated['visibility'] === 'public' ? 'public' : 'local';
            $path = $file->store('skillverse/media', $disk);
            MediaAsset::create([
                'uploaded_by' => auth()->id(),
                'disk' => $disk,
                'path' => $path,
                'original_name' => mb_substr($file->getClientOriginalName(), 0, 191),
                'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                'size_bytes' => $file->getSize(),
                'visibility' => $validated['visibility'],
            ]);
        }

        return redirect()->route('admin.media.index')->with('success', 'Files uploaded successfully.');
    }

    public function destroy(MediaAsset $media)
    {
        if ($media->disk && $media->path) {
            Storage::disk($media->disk)->delete($media->path);
        }
        $media->delete();
        return back()->with('success', 'Media asset deleted.');
    }
}
