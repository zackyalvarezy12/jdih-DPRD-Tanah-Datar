<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\AdminLog;
use App\Support\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::latest();

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $news = $query->paginate(15)->withQueryString();
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'excerpt'      => 'nullable|string|max:500',
            'type'         => 'required|in:berita,pengumuman,siaran_pers',
            'thumbnail'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = ImageUpload::storeOptimized($request->file('thumbnail'), 'news/thumbnails', 1200);
        }

        $validated['created_by']   = auth()->id();
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $request->boolean('is_published') ? now() : null;

        $news = News::create($validated);

        AdminLog::record('created', 'News', $news->id, "Berita dibuat: {$news->title}");

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $beritum)
    {
        return view('admin.news.edit', compact('beritum'));
    }

    public function update(Request $request, News $beritum)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'excerpt'      => 'nullable|string|max:500',
            'type'         => 'required|in:berita,pengumuman,siaran_pers',
            'thumbnail'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($beritum->thumbnail) {
                Storage::disk('public')->delete($beritum->thumbnail);
            }
            $validated['thumbnail'] = ImageUpload::storeOptimized($request->file('thumbnail'), 'news/thumbnails', 1200);
        }

        $validated['is_published'] = $request->boolean('is_published');
        if ($request->boolean('is_published') && !$beritum->published_at) {
            $validated['published_at'] = now();
        }

        $beritum->update($validated);

        AdminLog::record('updated', 'News', $beritum->id, "Berita diperbarui: {$beritum->title}");

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $beritum)
    {
        if ($beritum->thumbnail) {
            Storage::disk('public')->delete($beritum->thumbnail);
        }

        AdminLog::record('deleted', 'News', $beritum->id, "Berita dihapus: {$beritum->title}");
        $beritum->delete();

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}
