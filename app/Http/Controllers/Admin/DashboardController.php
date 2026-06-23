<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Category;
use App\Models\News;
use App\Models\PageView;
use App\Models\GuestBook;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = Cache::remember('admin.dashboard.stats', 60, function () {
            return [
                'total_documents'  => Document::count(),
                'total_categories' => Category::count(),
                'total_news'       => News::count(),
                'total_visitors'   => PageView::whereDate('view_date', today())->distinct('ip_address')->count(),
                'total_downloads'  => Document::sum('download_count'),
                'total_views'      => Document::sum('view_count'),
                'guest_books'      => GuestBook::count(),
                'pending_guests'   => GuestBook::where('is_approved', false)->count(),
            ];
        });

        $latestDocuments = Cache::remember('admin.dashboard.latest_documents', 60, function () {
            return Document::with('category')->latest()->limit(5)->get();
        });

        return view('admin.dashboard.index', compact('stats', 'latestDocuments'));
    }
}