<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryItem;
use App\Models\AdminLog;
use App\Support\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type', 'foto');
        $galleries = Gallery::where('type', $type)
            ->withCount('items')
            ->latest()
            ->paginate(15);
        
        return view('admin.galleries.index', compact('galleries', 'type'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'type'         => 'required|in:foto,video',
            'images.*'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'video_links'  => ['nullable', 'string', function ($attribute, $value, $fail) {
                $lines = preg_split('/\r?\n/', $value);
                foreach ($lines as $line) {
                    $url = trim($line);
                    if (! $url) {
                        continue;
                    }
                    if (! preg_match('/^(https?:\/\/)?(www\.|m\.)?(youtube\.com\/(watch\?(?:.*&)?v=|embed\/)|youtu\.be\/)[A-Za-z0-9_-]{11}(?:[?&].*)?$/i', $url)) {
                        $fail('Setiap baris link video harus berupa URL YouTube yang valid.');
                        return;
                    }
                }
            }],
            'is_published' => 'boolean',
        ]);

        $gallery = Gallery::create([
            'created_by'   => auth()->id(),
            'title'        => $request->title,
            'description'  => $request->description,
            'type'         => $request->type,
            'is_published' => $request->boolean('is_published', true),
        ]);

        if ($request->type === 'foto' && $request->hasFile('images')) {
            foreach ($request->file('images') as $i => $image) {
                $path = ImageUpload::storeOptimized($image, 'galleries/items');
                $dimensions = getimagesize(storage_path('app/public/' . $path));
                GalleryItem::create([
                    'gallery_id' => $gallery->id,
                    'file_path'  => $path,
                    'width'      => $dimensions[0] ?? null,
                    'height'     => $dimensions[1] ?? null,
                    'sort_order' => $i,
                ]);
            }
        }

        if ($request->type === 'video' && $request->filled('video_links')) {
            $links = preg_split('/\r?\n/', $request->video_links);
            foreach ($links as $i => $link) {
                $url = trim($link);
                if (! $url) {
                    continue;
                }
                GalleryItem::create([
                    'gallery_id' => $gallery->id,
                    'file_path'  => $url,
                    'sort_order' => $i,
                ]);
            }
        }

        AdminLog::record('created', 'Gallery', $gallery->id, "Galeri dibuat: {$gallery->title}");

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil ditambahkan.');
    }

    public function show(Gallery $galeri)
    {
        $galeri->load('items');
        return view('admin.galleries.show', compact('galeri'));
    }

    public function edit(Gallery $galeri)
    {
        $galeri->load('items');
        return view('admin.galleries.edit', compact('galeri'));
    }

    public function update(Request $request, Gallery $galeri)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'type'         => 'required|in:foto,video',
            'images.*'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'video_links'  => ['nullable', 'string', function ($attribute, $value, $fail) {
                $lines = preg_split('/\r?\n/', $value);
                foreach ($lines as $line) {
                    $url = trim($line);
                    if (! $url) {
                        continue;
                    }
                    if (! preg_match('/^(https?:\/\/)?(www\.|m\.)?(youtube\.com\/(watch\?(?:.*&)?v=|embed\/)|youtu\.be\/)[A-Za-z0-9_-]{11}(?:[?&].*)?$/i', $url)) {
                        $fail('Setiap baris link video harus berupa URL YouTube yang valid.');
                        return;
                    }
                }
            }],
            'is_published' => 'boolean',
        ]);

        if ($galeri->type !== $request->type) {
            $galeri->items()->delete();
        }

        $galeri->update([
            'title'        => $request->title,
            'description'  => $request->description,
            'type'         => $request->type,
            'is_published' => $request->boolean('is_published'),
        ]);

        if ($request->type === 'foto' && $request->hasFile('images')) {
            $lastOrder = $galeri->items()->max('sort_order') ?? 0;
            foreach ($request->file('images') as $i => $image) {
                $path = ImageUpload::storeOptimized($image, 'galleries/items');
                $dimensions = getimagesize(storage_path('app/public/' . $path));
                GalleryItem::create([
                    'gallery_id' => $galeri->id,
                    'file_path'  => $path,
                    'width'      => $dimensions[0] ?? null,
                    'height'     => $dimensions[1] ?? null,
                    'sort_order' => $lastOrder + $i + 1,
                ]);
            }
        }

        if ($request->type === 'video' && $request->filled('video_links')) {
            $lastOrder = $galeri->items()->max('sort_order') ?? 0;
            $links = preg_split('/\r?\n/', $request->video_links);
            foreach ($links as $i => $link) {
                $url = trim($link);
                if (! $url) {
                    continue;
                }
                GalleryItem::create([
                    'gallery_id' => $galeri->id,
                    'file_path'  => $url,
                    'sort_order' => $lastOrder + $i + 1,
                ]);
            }
        }

        AdminLog::record('updated', 'Gallery', $galeri->id, "Galeri diperbarui: {$galeri->title}");

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $galeri)
    {
        foreach ($galeri->items as $item) {
            Storage::disk('public')->delete($item->file_path);
        }

        AdminLog::record('deleted', 'Gallery', $galeri->id, "Galeri dihapus: {$galeri->title}");
        $galeri->delete();

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil dihapus.');
    }
}
