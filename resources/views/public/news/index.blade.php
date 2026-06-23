@extends('layouts.public')
@section('title', 'Berita — JDIH DPRD Kabupaten Tanah Datar')

@section('content')
{{-- Header Section --}}
<div class="bg-slate-50 py-10">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-3">Berita & Pengumuman</h1>
        <p class="text-slate-600 text-lg">Informasi terkini dari DPRD Kabupaten Tanah Datar</p>

        {{-- Stats --}}
        <div class="flex flex-wrap items-center gap-6 mt-6 text-sm text-slate-500">
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
                {{ $news->total() }} Berita
            </span>
        </div>
    </div>
</div>

{{-- Filter Tabs --}}
<div class="max-w-7xl mx-auto px-4 -mt-6 relative z-20">
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('news.index') }}" 
           class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ !request('type') ? 'bg-gradient-to-r from-accent-mid to-accent-light text-gray-900 shadow-lg' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">
            Semua
        </a>
        @foreach(['berita' => 'Berita', 'pengumuman' => 'Pengumuman', 'siaran_pers' => 'Siaran Pers'] as $type => $label)
        <a href="{{ route('news.index', ['type' => $type]) }}" 
           class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('type') === $type ? 'bg-gradient-to-r from-accent-mid to-accent-light text-gray-900 shadow-lg' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>
</div>

{{-- News List --}}
<div class="max-w-7xl mx-auto px-4 py-10">
    @if($news->count())
    <div class="grid gap-10 lg:grid-cols-[2fr_0.9fr]">
        <div class="space-y-8">
            <div class="grid gap-6 sm:grid-cols-2">
                @foreach($news as $item)
                <article class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:shadow-lg">
                    <a href="{{ route('news.show', $item->slug) }}" class="block">
                        <div class="relative h-48 overflow-hidden bg-slate-100">
                            @if($item->thumbnail)
                            <img src="{{ Storage::url($item->thumbnail) }}" alt="{{ $item->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400">Tanpa Gambar</div>
                            @endif
                        </div>
                        <div class="p-5">
                            <div class="flex items-center justify-between gap-3 text-xs uppercase tracking-[0.2em] text-slate-500">
                                <span>{{ ucfirst(str_replace('_', ' ', $item->type)) }}</span>
                                <span>{{ $item->created_at->translatedFormat('d F Y') }}</span>
                            </div>
                            <h3 class="mt-3 text-lg font-semibold text-slate-900 line-clamp-2">{{ $item->title }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-500 line-clamp-3">{{ $item->excerpt ?? Str::limit(strip_tags($item->content), 110) }}</p>
                        </div>
                    </a>
                </article>
                @endforeach
            </div>

            @if($news->hasPages())
            <div class="mt-6 flex flex-wrap items-center justify-center gap-2">
                @if($news->currentPage() > 1)
                <a href="{{ $news->previousPageUrl() }}" class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 transition">←</a>
                @endif

                @foreach($news->getUrlRange(max(1, $news->currentPage() - 2), min($news->lastPage(), $news->currentPage() + 2)) as $page => $url)
                <a href="{{ $url }}" class="inline-flex min-w-[44px] items-center justify-center rounded-lg px-4 py-2 text-sm font-medium transition {{ $page == $news->currentPage() ? 'bg-indigo-700 text-white' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100' }}">{{ $page }}</a>
                @endforeach

                @if($news->currentPage() < $news->lastPage())
                <a href="{{ $news->nextPageUrl() }}" class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 transition">→</a>
                @endif
            </div>
            @endif
        </div>

        <aside class="space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Berita Terbaru</h3>
                <div class="mt-5 space-y-4">
                    @foreach($latestNews as $latest)
                    <a href="{{ route('news.show', $latest->slug) }}" class="block rounded-3xl border border-slate-200 p-4 transition hover:border-indigo-300 hover:bg-slate-50">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-500">{{ ucfirst(str_replace('_',' ', $latest->type)) }}</p>
                        <h4 class="mt-2 font-semibold text-slate-900 line-clamp-2">{{ $latest->title }}</h4>
                        <p class="mt-2 text-xs text-slate-400">{{ $latest->created_at->translatedFormat('d F Y') }}</p>
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Statistik Berita</h3>
                <div class="mt-5 space-y-3 text-sm text-slate-600">
                    <div class="flex justify-between">
                        <span>Total Berita</span>
                        <span class="font-semibold text-slate-900">{{ $news->total() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Berita 30 hari terakhir</span>
                        <span class="font-semibold text-green-600">{{ \App\Models\News::where('created_at', '>=', now()->subDays(30))->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Total Dilihat</span>
                        <span class="font-semibold text-blue-600">{{ $news->sum('view_count') }}</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
    @else
    <div class="text-center py-20">
        <div class="w-20 h-20 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
            </svg>
        </div>
        @php
            $emptyLabel = 'Belum ada informasi';
            if (request('type') === 'pengumuman') {
                $emptyLabel = 'Belum ada pengumuman';
            } elseif (request('type') === 'siaran_pers') {
                $emptyLabel = 'Belum ada siaran pers';
            }
        @endphp
        <p class="text-gray-400 text-lg">{{ $emptyLabel }}</p>
        <a href="{{ route('public.home') }}" class="inline-block mt-4 text-indigo-700 hover:text-indigo-900 font-medium">← Kembali ke Beranda</a>
    </div>
    @endif
</div>

{{-- Informasi Tambahan --}}
<div class="mt-12 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    {{-- Statistik Berita --}}
    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Statistik Berita</h3>
        </div>
        <div class="space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Total Berita</span>
                <span class="text-sm font-semibold text-indigo-600">{{ $news->total() }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Berita Terbaru</span>
                <span class="text-sm font-semibold text-green-600">{{ \App\Models\News::where('created_at', '>=', now()->subDays(30))->count() }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Total Dilihat</span>
                <span class="text-sm font-semibold text-blue-600">{{ $news->sum('view_count') }}</span>
            </div>
        </div>
    </div>

    {{-- Tentang Berita --}}
    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Tentang Berita</h3>
        </div>
        <p class="text-sm text-gray-600 leading-relaxed">
            Berita DPRD berisi informasi terbaru tentang kegiatan, keputusan, dan perkembangan 
            DPRD Kabupaten Tanah Datar yang disajikan secara akurat dan terkini.
        </p>
    </div>

    {{-- Kategori Berita --}}
    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Kategori Berita</h3>
        </div>
        <div class="space-y-2">
            @php
            $categories = \App\Models\News::selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->orderBy('count', 'desc')
                ->get();
            @endphp
            @forelse($categories as $cat)
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $cat->type)) }}</span>
                <span class="text-xs bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">{{ $cat->count }}</span>
            </div>
            @empty
            <p class="text-sm text-gray-500">Belum ada kategori</p>
            @endforelse
        </div>
    </div>
</div>

@endsection