<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');
        $galleries = Gallery::with('items')
            ->published()
            ->when($type, fn($query) => $query->where('type', $type))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $recentGalleries = Gallery::with('items')
            ->published()
            ->when($type, fn($query) => $query->where('type', $type))
            ->latest()
            ->take(5)
            ->get();

        return view('public.gallery.index', compact('galleries', 'recentGalleries', 'type'));
    }

    public function show(string $slug)
    {
        $gallery = Gallery::with('items')->published()->where('slug', $slug)->firstOrFail();
        return view('public.gallery.show', compact('gallery'));
    }
}