<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use App\Models\DocumentView;
use Illuminate\Support\Facades\Cache;     
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        $categories = Cache::remember('categories_active', 3600, function () {
            return Category::active()->orderBy('sort_order')->get();
        });

        $query = Document::with('category')->published();

        if ($keyword = request('q')) {
            $query->where(function ($sub) use ($keyword) {
                $sub->where('title', 'like', "%{$keyword}%")
                    ->orWhere('abstract', 'like', "%{$keyword}%");
            });
        }

        if ($docNumber = request('doc_number')) {
            $query->where('document_number', 'like', "%{$docNumber}%");
        }

        if ($year = request('year')) {
            $query->byYear($year);
        }

        $documents = $query->latest()->paginate(12)->withQueryString();

        return view('public.documents.index', compact('documents', 'categories'));
    }

    public function peraturan()
    {
        $documents  = Document::with('category')->published()
            ->byType('peraturan')->latest()->paginate(12);
        $categories = Cache::remember('categories_active.peraturan', 3600, function () {
            return Category::active()->where('document_type', 'peraturan')->orderBy('sort_order')->get();
        });
        return view('public.documents.index', compact('documents', 'categories'));
    }

    public function monografi()
    {
        $documents  = Document::with('category')->published()
            ->byType('monografi')->latest()->paginate(12);
        $categories = Cache::remember('categories_active.monografi', 3600, function () {
            return Category::active()->where('document_type', 'monografi')->orderBy('sort_order')->get();
        });
        return view('public.documents.index', compact('documents', 'categories'));
    }

    public function artikel()
    {
        $documents  = Document::with('category')->published()
            ->byType('artikel')->latest()->paginate(12);
        $categories = Cache::remember('categories_active.artikel', 3600, function () {
            return Category::active()->where('document_type', 'artikel')->orderBy('sort_order')->get();
        });
        return view('public.documents.index', compact('documents', 'categories'));
    }

    public function yurisprudensi()
    {
        $documents  = Document::with('category')->published()
            ->byType('yurisprudensi')->latest()->paginate(12);
        $categories = Cache::remember('categories_active.yurisprudensi', 3600, function () {
            return Category::active()->where('document_type', 'yurisprudensi')->orderBy('sort_order')->get();
        });
        return view('public.documents.index', compact('documents', 'categories'));
    }

   public function byCategory(Category $category)
    {
        $documents = Document::with('category')
            ->published()
            ->where('category_id', $category->id)
            ->latest()
            ->paginate(12);

        $categories = Cache::remember('categories_active', 3600, function () {
            return Category::active()->orderBy('sort_order')->get();
        });

        return view('public.documents.index', compact('documents', 'categories', 'category'));
    }

    public function show(string $slug)
    {
        $document = Document::with('category')->published()
            ->where('slug', $slug)->firstOrFail();

        $this->trackView($document);

        $related = Document::with('category')->published()
            ->where('category_id', $document->category_id)
            ->where('id', '!=', $document->id)
            ->limit(4)->get();

        return view('public.documents.show', compact('document', 'related'));
    }

    public function read(string $slug)
    {
        $document = Document::published()->where('slug', $slug)->firstOrFail();
        abort_if(!$document->file_path, 404);

        $path = storage_path('app/' . $document->file_path);
        abort_if(!file_exists($path), 404);

        return response()->file($path, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $document->file_original_name . '"',
        ]);
    }

    public function download(string $slug)
    {
        $document = Document::published()->where('slug', $slug)->firstOrFail();
        abort_if(!$document->file_path, 404);

        $path = storage_path('app/' . $document->file_path);
        abort_if(!file_exists($path), 404);

        $document->increment('download_count');

        return response()->download($path, $document->file_original_name);
    }

    private function trackView(Document $document): void
    {
        $ip   = request()->ip();
        $date = now()->toDateString();

        $exists = DocumentView::where('document_id', $document->id)
            ->where('ip_address', $ip)
            ->where('view_date', $date)
            ->exists();

        if (!$exists) {
            DocumentView::create([
                'document_id' => $document->id,
                'ip_address'  => $ip,
                'device'      => $this->detectDevice(),
                'view_date'   => $date,
            ]);
            $document->increment('view_count');
        }
    }

    private function detectDevice(): string
    {
        $ua = strtolower(request()->userAgent() ?? '');
        if (str_contains($ua, 'mobile') || str_contains($ua, 'android')) return 'mobile';
        if (str_contains($ua, 'tablet') || str_contains($ua, 'ipad'))    return 'tablet';
        return 'desktop';
    }
}
