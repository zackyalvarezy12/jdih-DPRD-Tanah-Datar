@extends('layouts.public')
@section('title', 'Dokumen Hukum — JDIH DPRD Kabupaten Tanah Datar')

@section('content')

{{-- Header --}}
<div class="bg-slate-50 border-b border-slate-200 py-10">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-semibold text-slate-900 mb-3">Dokumen Hukum</h1>
        <p class="text-slate-600 text-base">Temukan peraturan, keputusan, dan produk hukum DPRD Kabupaten Tanah Datar</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-col lg:flex-row gap-6">

        {{-- SIDEBAR FILTER --}}
        <aside class="w-full lg:w-64 flex-shrink-0">
            
            <form id="filter-form" method="GET" class="space-y-4 relative">
                {{-- Search --}}
                <div class="bg-white border border-gray-100 rounded-xl p-4 relative">
                    <input type="text" name="q" id="searchTitle" value="{{ request('q') }}"
                        placeholder="Cari judul dokumen..."
                        class="w-full px-3 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-accent-light mb-2"
                        autocomplete="off">
                    <input type="text" name="doc_number" id="searchDocNumber" value="{{ request('doc_number') }}"
                        placeholder="Cari nomor dokumen..."
                        class="w-full px-3 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-accent-light"
                        autocomplete="off">
                    <button type="submit"
                        class="w-full mt-3 bg-gradient-to-r from-accent-mid to-accent-light text-gray-900 text-sm py-2 rounded-lg hover:from-accent-light hover:to-accent-mid transition-colors font-medium">
                        Cari
                    </button>
                    
                    {{-- Suggestion Dropdown --}}
                    <div id="docSuggestions" class="jdih-suggestions hidden absolute top-full left-0 right-0 mt-1 z-40" 
                         style="margin-left: -1rem; margin-right: -1rem; width: calc(100% + 2rem)"></div>
                </div>

                {{-- Filter Tahun --}}
                <div class="bg-white border border-gray-100 rounded-xl p-4">
                    <h3 class="text-sm font-medium text-gray-900 mb-3">Filter Tahun</h3>
                    <select name="year" onchange="document.getElementById('filter-form').submit()"
                        class="w-full px-3 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-accent-light">
                        <option value="">Semua Tahun</option>
                        @for($y = date('Y'); $y >= 1945; $y--)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </form>

            {{-- Kategori --}}
            <div class="bg-white border border-gray-100 rounded-xl p-4">
                <h3 class="text-sm font-medium text-gray-900 mb-3">Kategori</h3>
                <div class="space-y-1">
                    <a href="{{ route('documents.index', ['q' => request('q'), 'doc_number' => request('doc_number'), 'year' => request('year')]) }}"
                       class="flex items-center gap-2 px-2 py-1.5 rounded-lg text-sm transition-colors
                              {{ !request('category') ? 'bg-indigo-100 text-indigo-900 font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span class="w-2 h-2 rounded-full bg-gray-300 flex-shrink-0"></span>
                        Semua Kategori
                    </a>
                    @foreach($categories as $cat)
                    <a href="{{ route('documents.by-category', ['category' => $cat->slug, 'q' => request('q'), 'doc_number' => request('doc_number'), 'year' => request('year')]) }}"
                       class="flex items-center gap-2 px-2 py-1.5 rounded-lg text-sm transition-colors
                              {{ request()->routeIs('documents.by-category') && request()->route('category') == $cat->slug
                                  ? 'bg-indigo-100 text-indigo-900 font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span class="w-2 h-2 rounded-full flex-shrink-0"
                              style="background-color: {{ $cat->color ?? '#6B7280' }}"></span>
                        <span class="flex-1 text-xs">{{ $cat->name }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </aside>

        {{-- KONTEN UTAMA --}}
        <div class="flex-1">

            {{-- Filter tabs --}}
            <div class="flex gap-2 mb-5 flex-wrap">
                @foreach([
                    ['route' => 'documents.index',        'label' => 'Semua'],
                    ['route' => 'documents.peraturan',    'label' => 'Peraturan'],
                    ['route' => 'documents.monografi',    'label' => 'Monografi'],
                    ['route' => 'documents.artikel',      'label' => 'Artikel'],
                    ['route' => 'documents.yurisprudensi','label' => 'Yurisprudensi'],
                ] as $tab)
                <a href="{{ route($tab['route']) }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium transition-colors
                          {{ request()->routeIs($tab['route'])
                              ? 'bg-gradient-to-r from-accent-mid to-accent-light text-gray-900'
                              : 'bg-white border border-gray-200 text-gray-600 hover:border-indigo-300 hover:text-indigo-700' }}">
                    {{ $tab['label'] }}
                </a>
                @endforeach
            </div>

            {{-- Info hasil --}}
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500">
                    Menampilkan <strong>{{ $documents->firstItem() ?? 0 }}–{{ $documents->lastItem() ?? 0 }}</strong>
                    dari <strong>{{ $documents->total() }}</strong> dokumen
                    @if(request()->hasAny(['q','doc_number','year']))
                        dengan filter aktif
                    @endif
                </p>
                @if(request()->hasAny(['q','doc_number','year']))
                <a href="{{ route('documents.index') }}" class="text-xs text-red-500 hover:underline font-medium">
                    Reset semua filter
                </a>
                @endif
            </div>

            {{-- Daftar Dokumen --}}
            <div class="space-y-3">
                @forelse($documents as $doc)
                <div class="bg-white border border-gray-100 rounded-xl p-4 hover:border-indigo-200 hover:shadow-sm transition-all">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-indigo-50 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="text-xs px-2 py-0.5 rounded-full text-white font-medium"
                                      style="background-color: {{ $doc->category->color ?? '#1B5E20' }}">
                                    {{ $doc->category->name ?? '-' }}
                                </span>
                                @if($doc->year)
                                <span class="text-xs text-gray-400">{{ $doc->year }}</span>
                                @endif
                                <span class="text-xs px-2 py-0.5 rounded-full
                                    {{ $doc->status === 'aktif' ? 'bg-indigo-50 text-indigo-700' :
                                       ($doc->status === 'dicabut' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                                    {{ ucfirst($doc->status) }}
                                </span>
                            </div>
                            <h3 class="text-sm font-medium text-gray-900 leading-snug">
                                <a href="{{ route('documents.show', $doc->slug) }}"
                                   class="hover:text-indigo-700 transition-colors">
                                    {{ $doc->title }}
                                </a>
                            </h3>
                            @if($doc->document_number)
                            <p class="text-xs text-gray-400 mt-0.5">No. {{ $doc->document_number }}</p>
                            @endif
                            @if($doc->abstract)
                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $doc->abstract }}</p>
                            @endif
                        </div>
                        <div class="flex flex-col items-end gap-2 flex-shrink-0">
                            <div class="flex gap-2">
                                <a href="{{ route('documents.show', $doc->slug) }}"
                                   class="text-xs text-indigo-800 border border-indigo-200 px-3 py-1.5 rounded-lg hover:bg-indigo-50 transition-colors">
                                    Detail
                                </a>
                                @if($doc->file_path)
                                <a href="{{ route('documents.download', $doc->slug) }}"
                                   class="text-xs text-white bg-gradient-to-r from-accent-mid to-accent-light px-3 py-1.5 rounded-lg hover:from-accent-light hover:to-accent-mid transition-colors">
                                    Unduh
                                </a>
                                @endif
                            </div>
                            <div class="flex items-center gap-3 text-xs text-gray-400">
                                <span>{{ number_format($doc->view_count) }} dilihat</span>
                                <span>{{ number_format($doc->download_count) }} unduhan</span>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-16">
                    <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-gray-400 text-sm">Tidak ada dokumen ditemukan</p>
                    <a href="{{ route('documents.index') }}" class="text-sm text-indigo-700 hover:text-indigo-900 hover:underline mt-2 inline-block">
                        Lihat semua dokumen
                    </a>
                </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($documents->hasPages())
            <div class="mt-6">{{ $documents->links() }}</div>
            @endif
        </div>
    </div>
</div>

{{-- Informasi Tambahan --}}
<div class="mt-12 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    {{-- Statistik Dokumen --}}
    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Statistik Dokumen</h3>
        </div>
        <div class="space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Total Dokumen</span>
                <span class="text-sm font-semibold text-indigo-600">{{ $documents->total() }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Dokumen Aktif</span>
                <span class="text-sm font-semibold text-green-600">{{ \App\Models\Document::where('status', 'aktif')->count() }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Kategori</span>
                <span class="text-sm font-semibold text-blue-600">{{ \App\Models\Category::count() }}</span>
            </div>
        </div>
    </div>

    {{-- Cara Menggunakan --}}
    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Cara Menggunakan</h3>
        </div>
        <ul class="text-sm text-gray-600 space-y-2">
            <li class="flex items-start gap-2">
                <span class="w-1.5 h-1.5 bg-green-500 rounded-full mt-2 flex-shrink-0"></span>
                Gunakan pencarian untuk menemukan dokumen spesifik
            </li>
            <li class="flex items-start gap-2">
                <span class="w-1.5 h-1.5 bg-green-500 rounded-full mt-2 flex-shrink-0"></span>
                Filter berdasarkan tahun atau kategori
            </li>
            <li class="flex items-start gap-2">
                <span class="w-1.5 h-1.5 bg-green-500 rounded-full mt-2 flex-shrink-0"></span>
                Klik judul dokumen untuk melihat detail lengkap
            </li>
        </ul>
    </div>

    {{-- Bantuan --}}
    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Butuh Bantuan?</h3>
        </div>
        <p class="text-sm text-gray-600 mb-4">
            Jika Anda kesulitan menemukan dokumen yang dibutuhkan atau memiliki pertanyaan tentang produk hukum.
        </p>
        <a href="{{ route('guest-book.index') }}" class="inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-700 font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            Isi Buku Tamu
        </a>
    </div>
</div>

<script>
// ─────────────────────────────────────────────────────────────
// LIVE SUGGESTIONS untuk pencarian dokumen
// ─────────────────────────────────────────────────────────────
const searchTitle = document.getElementById('searchTitle');
const searchDocNumber = document.getElementById('searchDocNumber');
const suggestDropdown = document.getElementById('docSuggestions');
let suggestTimeout = null;

// Handle input pada kedua field
[searchTitle, searchDocNumber].forEach(input => {
    input.addEventListener('input', handleSuggestInput);
});

function handleSuggestInput() {
    const titleQuery = searchTitle.value.trim();
    const docQuery = searchDocNumber.value.trim();
    const query = titleQuery || docQuery;
    
    if (suggestTimeout) clearTimeout(suggestTimeout);
    
    if (query.length < 2) {
        suggestDropdown.classList.add('hidden');
        return;
    }
    
    // Show loading
    suggestDropdown.innerHTML = '<div class="jdih-suggest-loading" style="padding: 12px;"><span class="jdih-suggest-spinner"></span> Mencari...</div>';
    suggestDropdown.classList.remove('hidden');
    
    suggestTimeout = setTimeout(() => {
        fetchDocumentSuggestions(query);
    }, 350);
}

async function fetchDocumentSuggestions(query) {
    try {
        const params = new URLSearchParams({
            q: query,
            source: 'documents'
        });
        
        const response = await fetch(`{{ route('search.suggest') }}?${params}`, {
            headers: { 'Accept': 'application/json' }
        });
        
        if (!response.ok) {
            const body = await response.text();
            console.error('Suggestion fetch failed', response.status, body);
            throw new Error(`HTTP ${response.status}`);
        }

        const data = await response.json();
        displayDocumentSuggestions(Array.isArray(data.suggestions) ? data.suggestions : [], query);
    } catch (error) {
        console.error('Suggestion error:', error);
        suggestDropdown.innerHTML = '<div class="jdih-suggest-empty" style="padding: 12px;"><span>Gagal memuat saran</span></div>';
    }
}

function escapeHtml(text) {
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function displayDocumentSuggestions(suggestions, query) {
    if (!suggestions || suggestions.length === 0) {
        suggestDropdown.innerHTML = `
            <div class="jdih-suggest-empty" style="padding: 12px; text-align: center; color: #9ca3af; font-size: 13px;">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto 4px; display: block; opacity: 0.5;">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65" stroke-linecap="round"/>
                </svg>
                Tidak ada dokumen untuk "<span style=\"font-weight:600\">${escapeHtml(query)}</span>"
            </div>
        `;
        return;
    }
    
    let html = '';
    suggestions.forEach(item => {
        html += `
            <a href="${item.url}" class="jdih-suggest-item">
                <span class="jdih-suggest-icon" style="color:${item.color}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </span>
                <span class="jdih-suggest-text">
                    <span class="jdih-suggest-title">${highlightText(item.label, query)}</span>
                    ${item.sub ? `<span class="jdih-suggest-sub">${item.sub}</span>` : ''}
                </span>
                <span class="jdih-suggest-badge" style="background:${item.color}20;color:${item.color}">Dokumen</span>
            </a>
        `;
    });
    
    html += `<a href="{{ route('documents.index') }}?q=${encodeURIComponent(query)}" class="jdih-suggest-all">
        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65" stroke-linecap="round"/>
        </svg>
        Lihat semua hasil untuk "<span style=\"font-weight:600\">${escapeHtml(query)}</span>"
    </a>`;
    
    suggestDropdown.innerHTML = html;
}

function highlightText(text, query) {
    const escaped = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    const regex = new RegExp(`(${escaped})`, 'gi');
    return text.replace(regex, '<mark>$1</mark>');
}

// Tutup suggestion saat klik di luar atau item
document.addEventListener('click', (e) => {
    if (!e.target.closest('form') && !e.target.closest('#docSuggestions')) {
        suggestDropdown.classList.add('hidden');
    }
});

// Tutup suggestion saat klik item
suggestDropdown.addEventListener('click', (e) => {
    if (e.target.closest('.jdih-suggest-item, .jdih-suggest-all')) {
        setTimeout(() => suggestDropdown.classList.add('hidden'), 0);
    }
});
</script>
@endsection
