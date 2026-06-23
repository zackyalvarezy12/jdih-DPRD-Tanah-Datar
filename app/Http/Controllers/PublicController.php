<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\News;
use App\Models\Agenda;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PublicController extends Controller
{
    public function home()
    {
        $stats = Cache::remember('public.home.stats', 300, function () {
            return [
                'documents'  => Document::published()->count(),
                'categories' => Category::active()->count(),
            ];
        });

        $latestDocuments = Cache::remember('public.home.latest_documents', 300, function () {
            return Document::with('category')
                ->published()
                ->latest()
                ->limit(4)
                ->get();
        });

        $latestNews = Cache::remember('public.home.latest_news', 300, function () {
            return News::published()
                ->latest('published_at')
                ->limit(4)
                ->get();
        });

        $upcomingAgendas = Cache::remember('public.home.upcoming_agendas', 300, function () {
            return Agenda::published()
                ->where('start_datetime', '>', now())
                ->whereNotIn('status', ['gagal_verifikasi'])
                ->orderBy('start_datetime')
                ->limit(4)
                ->get();
        });

        $todayAgendas = Cache::remember('public.home.today_agendas', 300, function () {
            return Agenda::published()
                ->whereDate('start_datetime', today())
                ->whereIn('status', ['berlangsung', 'akan_datang'])
                ->orderBy('start_datetime')
                ->get();
        });

        $failedAgendas = Cache::remember('public.home.failed_agendas', 300, function () {
            return Agenda::published()
                ->where('status', 'gagal_verifikasi')
                ->orderBy('start_datetime')
                ->get();
        });

        $categories = Cache::remember('public.home.categories', 300, function () {
            return Category::active()->orderBy('name')->get();
        });

        return view('public.home', compact(
            'stats',
            'latestDocuments',
            'latestNews',
            'upcomingAgendas',
            'todayAgendas',
            'failedAgendas',
            'categories'
        ));
    }

    public function documents(Request $request)
    {
        $query = Document::with(['category', 'files'])->published();

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category_id', $request->category);
        }

        // Year filter
        if ($request->has('year') && !empty($request->year)) {
            $query->whereYear('created_at', $request->year);
        }

        $documents = $query->latest()->paginate(12);
        $categories = Cache::remember('public.documents.categories', 3600, function () {
            return Category::all();
        });
        $years = Cache::remember('public.documents.years', 3600, function () {
            return Document::published()->selectRaw('YEAR(created_at) as year')
                ->distinct()
                ->orderBy('year', 'desc')
                ->pluck('year');
        });

        return view('public.documents', compact('documents', 'categories', 'years'));
    }

    public function documentShow(Document $document)
    {
        $document->load(['category', 'files', 'createdBy']);
        return view('public.document-show', compact('document'));
    }

    public function about()
    {
        return view('public.about');
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:100',
            'message' => 'required|string|max:2000',
        ]);

        \App\Models\ContactMessage::create($data);

        return redirect()->back()->with('success', 'Pesan Anda telah terkirim. Tim kami akan segera merespons.');
    }
}
