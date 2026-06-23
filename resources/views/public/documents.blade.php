@extends('layouts.public')

@section('title', 'Dokumen - JDIH DPRD Kabupaten Tanah Datar')

@section('content')
<!-- Header -->
<section class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center">
            <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">
                Dokumen & Peraturan
            </h1>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                Temukan semua peraturan daerah, keputusan dewan, dan produk legislasi
                DPRD Kabupaten Tanah Datar
            </p>
        </div>
    </div>
</section>

<!-- Search and Filters -->
<section class="bg-slate-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Search Bar -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <form method="GET" action="{{ route('public.documents') }}" class="flex gap-4">
                <div class="flex-1">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari judul dokumen atau kata kunci..."
                           class="search-input w-full px-4 py-3 text-lg border border-slate-200 rounded-lg focus:border-primary-500 outline-none">
                </div>
                <button type="submit"
                        class="bg-primary-600 hover:bg-primary-700 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                    Cari
                </button>
            </form>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <form method="GET" action="{{ route('public.documents') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Category Filter -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Kategori</label>
                    <select name="category" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:border-primary-500 outline-none">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Year Filter -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Tahun</label>
                    <select name="year" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:border-primary-500 outline-none">
                        <option value="">Semua Tahun</option>
                        @foreach($years as $year)
                        <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Sort -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Urutkan</label>
                    <select name="sort" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:border-primary-500 outline-none">
                        <option value="latest">Terbaru</option>
                        <option value="oldest">Terlama</option>
                        <option value="title">Judul A-Z</option>
                    </select>
                </div>

                <div class="md:col-span-3 flex gap-4">
                    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('public.documents') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-6 py-2 rounded-lg font-medium transition-colors">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Documents Grid -->
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Results Info -->
        <div class="flex justify-between items-center mb-8">
            <p class="text-slate-600">
                Menampilkan {{ $documents->firstItem() ?? 0 }} - {{ $documents->lastItem() ?? 0 }}
                dari {{ $documents->total() }} dokumen
            </p>
            @if(request()->hasAny(['search', 'category', 'year']))
            <a href="{{ route('public.documents') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                Hapus Filter
            </a>
            @endif
        </div>

        @if($documents->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($documents as $document)
            <div class="document-card bg-white border border-slate-200 rounded-xl p-6 hover:shadow-xl transition-all duration-300">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-2 py-1 bg-primary-100 text-primary-700 text-xs font-medium rounded-full">
                                {{ $document->category->name ?? 'Umum' }}
                            </span>
                            <span class="text-xs text-slate-500">
                                {{ $document->created_at->format('d M Y') }}
                            </span>
                        </div>
                        <h3 class="font-semibold text-slate-900 mb-2 line-clamp-2">
                            {{ $document->title }}
                        </h3>
                        <p class="text-sm text-slate-600 mb-3 line-clamp-3">
                            {{ Str::limit($document->description, 120) }}
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('public.document.show', $document) }}"
                       class="flex-1 bg-primary-600 hover:bg-primary-700 text-white text-center py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                        Lihat Detail
                    </a>
                    @if($document->files->count() > 0)
                    <a href="{{ route('document.download', $document->files->first()) }}"
                       class="bg-secondary-600 hover:bg-secondary-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $documents->appends(request()->query())->links() }}
        </div>
        @else
        <!-- No Results -->
        <div class="text-center py-16">
            <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-slate-900 mb-2">Tidak ada dokumen ditemukan</h3>
            <p class="text-slate-600 mb-6">
                Coba ubah kata kunci pencarian atau filter yang Anda gunakan.
            </p>
            <a href="{{ route('public.documents') }}"
               class="inline-flex items-center px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition-colors">
                Lihat Semua Dokumen
            </a>
        </div>
        @endif
    </div>
</section>
@endsection