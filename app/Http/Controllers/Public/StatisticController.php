<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class StatisticController extends Controller
{
    public function index()
    {
        $perTahun = Cache::remember('public.statistics.per_tahun', 600, function () {
            return Document::select('year', DB::raw('COUNT(*) as total'))
                ->whereNotNull('year')
                ->published()
                ->groupBy('year')
                ->orderBy('year')
                ->get();
        });

        $perKategori = Cache::remember('public.statistics.per_kategori', 600, function () {
            return Category::withCount(['documents' => fn($q) => $q->published()])
                ->having('documents_count', '>', 0)
                ->orderByDesc('documents_count')
                ->get();
        });

        $totalDokumen  = Cache::remember('public.statistics.total_dokumen', 600, fn () => Document::published()->count());
        $totalUnduhan  = Cache::remember('public.statistics.total_unduhan', 600, fn () => Document::sum('download_count'));

        return view('public.statistics.index', compact(
            'perTahun', 'perKategori', 'totalDokumen', 'totalUnduhan'
        ));
    }
}