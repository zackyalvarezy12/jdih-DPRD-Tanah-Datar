<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Category;
use App\Models\News;
use App\Models\Infographic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    // ─────────────────────────────────────────────────────────
    //  AJAX — Live suggestions (dipanggil saat user mengetik)
    //  GET /search/suggest?q=...
    // ─────────────────────────────────────────────────────────
    public function suggest(Request $request)
    {
        $q = trim($request->get('q', ''));

        if (strlen($q) < 2) {
            return response()->json(['suggestions' => [], 'query' => $q]);
        }

        $sources = collect((array) $request->input('source', []))
            ->map(fn ($item) => Str::lower(trim($item)))
            ->filter()
            ->unique();

        if ($sources->isEmpty()) {
            $sources = collect(['documents', 'infographics', 'news', 'gallery']);
        }

        $year = trim($request->get('year', '')) ?: null;
        $categorySlug = trim($request->get('category', ''));
        $cacheKey = 'public.search.suggest.' . md5(json_encode([
            'q' => Str::lower($q),
            'sources' => $sources->sort()->values()->all(),
            'year' => $year,
            'category' => $categorySlug,
        ]));

        $payload = Cache::remember($cacheKey, 60, function () use ($q, $sources, $year, $categorySlug) {
        $category = null;
        if ($categorySlug) {
            $category = Category::active()->where('slug', $categorySlug)->first();
        }

        $suggestions = collect();

        if ($sources->contains('documents')) {
            $suggestions = $suggestions->concat(Document::published()
                ->select(['id', 'title', 'document_number', 'abstract', 'year', 'category_id', 'slug', 'thumbnail'])
                ->with('category:id,name,color')
                ->where(function ($query) use ($q) {
                    $query->where('title', 'like', "%{$q}%")
                          ->orWhere('document_number', 'like', "%{$q}%")
                          ->orWhere('abstract', 'like', "%{$q}%");
                })
                ->orderByDesc('year')
                ->limit(4)
                ->get()
                ->map(fn($doc) => [
                    'type'  => 'dokumen',
                    'label' => $doc->title,
                    'sub'   => collect([
                                   $doc->document_number ? 'No. '.$doc->document_number : null,
                                   $doc->year,
                                   $doc->category->name ?? null,
                               ])->filter()->implode(' · '),
                    'color' => $doc->category->color ?? '#1B5E20',
                    'url'   => route('documents.show', $doc->slug),
                    'image' => $this->resolveSuggestionImageUrl($doc->thumbnail),
                ]));
        }

        if ($sources->contains('infographics') && class_exists(Infographic::class)) {
            $suggestions = $suggestions->concat(Infographic::published()
                ->select(['id', 'title', 'description', 'slug', 'created_at', 'image_path'])
                ->where(function ($query) use ($q) {
                    $query->where('title', 'like', "%{$q}%")
                          ->orWhere('description', 'like', "%{$q}%");
                })
                ->limit(3)
                ->get()
                ->map(fn($item) => [
                    'type'  => 'infografis',
                    'label' => $item->title,
                    'sub'   => 'Infografis · ' . optional($item->created_at)->format('Y'),
                    'color' => '#7B3F00',
                    'url'   => route('infographics.show', $item->slug),
                    'image' => $this->resolveSuggestionImageUrl($item->image_path),
                ]));
        }

        if ($sources->contains('news') && class_exists(News::class)) {
            $suggestions = $suggestions->concat(News::published()
                ->select(['id', 'title', 'excerpt', 'content', 'slug', 'published_at', 'thumbnail'])
                ->where(function ($query) use ($q) {
                    $query->where('title', 'like', "%{$q}%")
                          ->orWhere('excerpt', 'like', "%{$q}%")
                          ->orWhere('content', 'like', "%{$q}%");
                })
                ->latest('published_at')
                ->limit(3)
                ->get()
                ->map(fn($item) => [
                    'type'  => 'berita',
                    'label' => $item->title,
                    'sub'   => 'Berita · ' . optional($item->published_at)->format('d/m/Y'),
                    'color' => '#1565C0',
                    'url'   => route('news.show', $item->slug),
                    'image' => $this->resolveSuggestionImageUrl($item->thumbnail),
                ]));
        }

        if ($sources->contains('gallery') && class_exists(\App\Models\Gallery::class)) {
            $suggestions = $suggestions->concat(\App\Models\Gallery::published()
                ->select(['id', 'title', 'description', 'slug', 'created_at', 'cover_image'])
                ->where(function ($query) use ($q) {
                    $query->where('title', 'like', "%{$q}%")
                          ->orWhere('description', 'like', "%{$q}%");
                })
                ->limit(3)
                ->get()
                ->map(fn($item) => [
                    'type'  => 'galeri',
                    'label' => $item->title,
                    'sub'   => 'Galeri · ' . optional($item->created_at)->format('Y'),
                    'color' => '#6B7280',
                    'url'   => route('gallery.show', $item->slug),
                    'image' => $this->resolveSuggestionImageUrl($item->cover_image),
                ]));
        }

        $suggestions = $suggestions->concat(Category::active()
            ->where('name', 'like', "%{$q}%")
            ->limit(2)
            ->get()
            ->map(fn($cat) => [
                'type'  => 'kategori',
                'label' => $cat->name,
                'sub'   => 'Kategori dokumen',
                'color' => $cat->color ?? '#854F0B',
                'url'   => route('documents.by-category', $cat->slug),
            ]));

        $yearSuggestions = collect();
        if (preg_match('/^\d{4}$/', $q) && Document::published()->where('year', $q)->exists()) {
            $yearSuggestions = collect([[
                'type'  => 'tahun',
                'label' => 'Dokumen tahun ' . $q,
                'sub'   => 'Filter berdasarkan tahun',
                'color' => '#1565C0',
                'url'   => route('search.index', array_filter([
                    'q' => $q,
                    'year' => $q,
                    'source' => ['documents'],
                ])),
            ]]);
        }

        $queryParams = ['q' => $q];
        if ($year) $queryParams['year'] = $year;
        if ($category) $queryParams['category'] = $category->slug;
        if ($sources->count() && $sources->count() < 4) {
            $queryParams['source'] = $sources->values()->all();
        }

        $suggestions = $suggestions
            ->unique('url')
            ->values()
            ->take(12);

        return [
            'suggestions'    => $suggestions,
            'query'          => $q,
            'total'          => $suggestions->count(),
            'search_all_url' => route('search.index', $queryParams),
        ];
        });

        return response()->json($payload);
    }

    protected function resolveSuggestionImageUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (preg_match('/^(https?:)?\/\//', $path) || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::url($path);
    }

    // ─────────────────────────────────────────────────────────
    //  Halaman hasil pencarian global
    //  GET /search?q=...
    // ─────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));

        $selectedSources = collect((array) $request->input('source', []))
            ->map(fn ($item) => Str::lower(trim($item)))
            ->filter()
            ->unique();

        $sources = $selectedSources->isEmpty()
            ? collect(['documents', 'infographics', 'news', 'gallery'])
            : $selectedSources;

        $year = trim($request->get('year', '')) ?: null;
        $categorySlug = trim($request->get('category', '')) ?: null;
        $category = $categorySlug ? Category::active()->where('slug', $categorySlug)->first() : null;

        $searchAllowed = $q || $year || $category || $selectedSources->isNotEmpty();

        $documents = collect();
        if ($searchAllowed && $sources->contains('documents')) {
            $documents = Document::published()
                ->with('category:id,name,color,slug')
                ->when($category, fn ($query) => $query->where('category_id', $category->id))
                ->when($year, fn ($query) => $query->byYear($year))
                ->when($q, function ($query) use ($q) {
                    $query->where(function ($query) use ($q) {
                        $query->where('title', 'like', "%{$q}%")
                              ->orWhere('document_number', 'like', "%{$q}%")
                              ->orWhere('abstract', 'like', "%{$q}%");
                    });
                })
                ->orderByDesc('year')
                ->limit(10)
                ->get();
        }

        $infographics = collect();
        if ($searchAllowed && $sources->contains('infographics') && class_exists(Infographic::class)) {
            $infographics = Infographic::published()
                ->when($year, fn ($query) => $query->whereYear('created_at', $year))
                ->when($q, function ($query) use ($q) {
                    $query->where(function ($query) use ($q) {
                        $query->where('title', 'like', "%{$q}%")
                              ->orWhere('description', 'like', "%{$q}%");
                    });
                })
                ->latest()
                ->limit(6)
                ->get();
        }

        $news = collect();
        if ($searchAllowed && $sources->contains('news') && class_exists(News::class)) {
            $news = News::published()
                ->when($year, fn ($query) => $query->whereYear('published_at', $year))
                ->when($q, function ($query) use ($q) {
                    $query->where(function ($query) use ($q) {
                        $query->where('title', 'like', "%{$q}%")
                              ->orWhere('excerpt', 'like', "%{$q}%")
                              ->orWhere('content', 'like', "%{$q}%");
                    });
                })
                ->latest()
                ->limit(6)
                ->get();
        }

        $galleries = collect();
        if ($searchAllowed && $sources->contains('gallery') && class_exists(\App\Models\Gallery::class)) {
            $galleries = \App\Models\Gallery::published()
                ->when($year, fn ($query) => $query->whereYear('created_at', $year))
                ->when($q, function ($query) use ($q) {
                    $query->where(function ($query) use ($q) {
                        $query->where('title', 'like', "%{$q}%")
                              ->orWhere('description', 'like', "%{$q}%");
                    });
                })
                ->latest()
                ->limit(6)
                ->get();
        }

        $totalResults = $documents->count() + $infographics->count() + $news->count() + $galleries->count();
        $categories = Category::active()->orderBy('name')->get();

        return view('search.index', compact(
            'q',
            'documents',
            'infographics',
            'news',
            'galleries',
            'totalResults',
            'sources',
            'year',
            'category',
            'categories'
        ));
    }
}
