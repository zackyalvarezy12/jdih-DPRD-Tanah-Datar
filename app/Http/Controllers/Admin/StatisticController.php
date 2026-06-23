<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageView;
use App\Models\Document;
use App\Models\GuestBook;
use Illuminate\Support\Facades\DB;

class StatisticController extends Controller
{
    public function index()
    {
        // Pengunjung 30 hari terakhir
        $visitorsPerDay = PageView::select(
                DB::raw('DATE(view_date) as date'),
                DB::raw('COUNT(DISTINCT ip_address) as total')
            )
            ->whereBetween('view_date', [now()->subDays(29), now()])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels   = [];
        $visitors = [];
        for ($i = 29; $i >= 0; $i--) {
            $date       = now()->subDays($i)->toDateString();
            $labels[]   = now()->subDays($i)->format('d/m');
            $found      = $visitorsPerDay->firstWhere('date', $date);
            $visitors[] = $found ? $found->total : 0;
        }

        // Device breakdown
        $devices = PageView::select('device', DB::raw('COUNT(*) as total'))
            ->whereMonth('view_date', now()->month)
            ->groupBy('device')
            ->pluck('total', 'device');

        // Dokumen terbanyak diunduh
        $topDownloads = Document::with('category')
            ->orderByDesc('download_count')
            ->limit(10)
            ->get();

        // Dokumen terbanyak dilihat
        $topViews = Document::with('category')
            ->orderByDesc('view_count')
            ->limit(10)
            ->get();

        // Ringkasan
        $summary = [
            'today'        => PageView::whereDate('view_date', today())->distinct('ip_address')->count(),
            'this_month'   => PageView::whereMonth('view_date', now()->month)->distinct('ip_address')->count(),
            'total'        => PageView::distinct('ip_address')->count(),
            'total_docs'   => Document::published()->count(),
            'total_unduh'  => Document::sum('download_count'),
            'pending_tamu' => GuestBook::where('is_approved', false)->count(),
        ];

        return view('admin.statistics.index', compact(
            'labels', 'visitors', 'devices',
            'topDownloads', 'topViews', 'summary'
        ));
    }
}