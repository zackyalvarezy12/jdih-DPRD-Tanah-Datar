<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\News;
use App\Models\Agenda;
use App\Models\GuestBook;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    /**
     * Global search for admin dashboard
     * Searches across documents, news, categories, and guest books
     */
    public function index(Request $request)
    {
        $q = $request->get('q', '');

        // Minimum 2 characters to search
        if (strlen($q) < 2) {
            return response()->json([
                'results' => [],
                'query' => $q,
                'total' => 0,
            ]);
        }

        $results = $this->searchDocuments($q)
            ->concat($this->searchNews($q))
            ->concat($this->searchCategories($q))
            ->concat($this->searchGuestBooks($q));

        return response()->json([
            'results' => $results->values()->all(),
            'query'   => $q,
            'total'   => $results->count(),
        ]);
    }

    /**
     * Search documents by title or document number
     */
    private function searchDocuments(string $q)
    {
        return Document::query()
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('document_number', 'like', "%{$q}%");
            })
            ->with('category')
            ->limit(4)
            ->get()
            ->map(function ($doc) {
                return [
                    'type'  => 'Dokumen',
                    'title' => $doc->title,
                    'sub'   => $doc->category->name ?? '-',
                    'url'   => route('admin.dokumen.show', ['dokumen' => $doc]),
                    'color' => '#1B5E20',
                    'icon'  => 'document',
                ];
            });
    }

    /**
     * Search news by title
     */
    private function searchNews(string $q)
    {
        return News::query()
            ->where('title', 'like', "%{$q}%")
            ->limit(3)
            ->get()
            ->map(function ($news) {
                return [
                    'type'  => 'Berita',
                    'title' => $news->title,
                    'sub'   => $news->created_at->format('d/m/Y'),
                    'url'   => route('admin.berita.edit', $news),
                    'color' => '#1565C0',
                    'icon'  => 'news',
                ];
            });
    }

    /**
     * Search categories by name
     */
    private function searchCategories(string $q)
    {
        return Category::query()
            ->where('name', 'like', "%{$q}%")
            ->limit(2)
            ->get()
            ->map(function ($cat) {
                return [
                    'type'  => 'Kategori',
                    'title' => $cat->name,
                    'sub'   => $cat->documents_count . ' dokumen',
                    'url'   => route('admin.kategori.edit', $cat),
                    'color' => $cat->color ?? '#854F0B',
                    'icon'  => 'category',
                ];
            });
    }

    /**
     * Search guest books by name or institution
     */
    private function searchGuestBooks(string $q)
    {
        return GuestBook::query()
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('institution', 'like', "%{$q}%");
            })
            ->limit(2)
            ->get()
            ->map(function ($guest) {
                return [
                    'type'  => 'Buku Tamu',
                    'title' => $guest->name,
                    'sub'   => $guest->institution ?? $guest->purpose,
                    'url'   => route('admin.e-tamu.show', $guest),
                    'color' => '#C62828',
                    'icon'  => 'guest',
                ];
            });
    }
}