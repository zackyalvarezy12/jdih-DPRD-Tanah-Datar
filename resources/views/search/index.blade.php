@extends('layouts.public')
@section('title', $q ? 'Hasil pencarian "' . $q . '" — JDIH DPRD Kabupaten Tanah Datar' : 'Pencarian — JDIH DPRD Kabupaten Tanah Datar')

@section('content')

@php
    $selectedSources = request('source', []);
    if (!is_array($selectedSources)) {
        $selectedSources = $selectedSources ? [$selectedSources] : [];
    }
    $selectedSources = collect($selectedSources)
        ->map(fn($item) => \Illuminate\Support\Str::lower(trim($item)))
        ->filter()
        ->unique()
        ->values()
        ->all();

    $hasFilters = !empty($selectedSources) || $year || $category;
    $showSearchPrompt = !$q && !$hasFilters;

    $allSources = [
        'documents'    => 'Dokumen',
        'infographics' => 'Infografis',
        'news'         => 'Berita',
        'gallery'      => 'Galeri',
    ];
@endphp

{{-- ═══════════ HERO HEADER ═══════════ --}}
<div class="search-hero">
    <div class="search-hero__inner">

        {{-- Breadcrumb --}}
        <nav class="search-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('public.home') }}">Beranda</a>
            <span aria-hidden="true">›</span>
            <span>Pencarian</span>
        </nav>

        {{-- Title --}}
        <div class="search-hero__title">
            <h1>
                @if($q || $hasFilters)
                    @if($q)
                        Hasil untuk "<span class='search-hero__keyword'>{{ $q }}</span>"
                    @else
                        Hasil pencarian
                    @endif
                @else
                    Pencarian
                @endif
            </h1>
            <p>Cari dokumen, berita, infografis, atau galeri resmi JDIH DPRD Kabupaten Tanah Datar.</p>
        </div>

        {{-- ─── Search Card ─── --}}
        <div id="resultSearchWrapper" class="jdih-search-wrapper">
            <form action="{{ route('search.index') }}" method="GET" id="resultSearchForm" autocomplete="off" class="search-card">

                {{-- Input utama --}}
                <div class="search-card__input-wrap">
                    <i class="search-card__input-icon ti ti-search" aria-hidden="true"></i>
                    <input
                        type="text"
                        name="q"
                        id="resultSearchInput"
                        value="{{ $q }}"
                        placeholder="Cari kata kunci, judul, atau nomor dokumen..."
                        class="search-card__input"
                        autocomplete="off"
                    >
                    @if($q)
                    <a href="{{ route('search.index') }}" class="search-card__clear" title="Hapus pencarian" aria-label="Hapus pencarian">
                        <i class="ti ti-x" aria-hidden="true"></i>
                    </a>
                    @endif
                </div>

                {{-- Filter baris --}}
                <div class="search-card__filters">

                    {{-- Sumber --}}
                    <div class="search-card__filter-group">
                        <p class="search-card__filter-label">Sumber</p>
                        <div class="search-card__chips">
                            @foreach($allSources as $key => $label)
                            <label class="search-chip {{ in_array($key, $selectedSources) ? 'search-chip--active' : '' }}">
                                <input type="checkbox" name="source[]" value="{{ $key }}" class="sr-only" {{ in_array($key, $selectedSources) ? 'checked' : '' }}>
                                {{ $label }}
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Tahun & Kategori --}}
                    <div class="search-card__selects">
                        <div class="search-card__select-wrap">
                            <label class="search-card__filter-label" for="filterYear">Tahun</label>
                            <select name="year" id="filterYear" class="search-card__select">
                                <option value="">Semua tahun</option>
                                @for($y = now()->year; $y >= 1945; $y--)
                                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>

                        <div class="search-card__select-wrap">
                            <label class="search-card__filter-label" for="filterCategory">Kategori</label>
                            <select name="category" id="filterCategory" class="search-card__select">
                                <option value="">Semua kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->slug }}" {{ optional($category)->slug === $cat->slug ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="search-card__submit">
                            <i class="ti ti-search" aria-hidden="true"></i>
                            <span>Cari</span>
                        </button>
                    </div>

                    {{-- Filter aktif summary (mobile friendly) --}}
                    @if($hasFilters || $q)
                    <div class="search-card__active-filters">
                        @if($q)
                        <span class="search-active-tag">
                            <i class="ti ti-search" aria-hidden="true"></i> {{ $q }}
                        </span>
                        @endif
                        @foreach($selectedSources as $src)
                        <span class="search-active-tag search-active-tag--source">
                            {{ $allSources[$src] ?? $src }}
                        </span>
                        @endforeach
                        @if($year)
                        <span class="search-active-tag">{{ $year }}</span>
                        @endif
                        @if($category)
                        <span class="search-active-tag">{{ optional($category)->name }}</span>
                        @endif
                        <a href="{{ route('search.index') }}" class="search-active-tag search-active-tag--reset">
                            <i class="ti ti-x" aria-hidden="true"></i> Reset
                        </a>
                    </div>
                    @endif

                </div>
            </form>

            {{-- Suggestions dropdown --}}
            <div class="jdih-suggestions" id="resultSuggestions" hidden></div>
        </div>

    </div>
</div>

{{-- ═══════════ MAIN CONTENT ═══════════ --}}
<div class="search-body">
    <div class="search-body__inner">

        @if($showSearchPrompt)
        {{-- ── Belum ada query ── --}}
        <div class="search-empty">
            <i class="ti ti-search search-empty__icon" aria-hidden="true"></i>
            <p class="search-empty__title">Mulai pencarian</p>
            <p class="search-empty__desc">Ketik kata kunci di atas atau pilih salah satu sumber untuk mencari dokumen, berita, infografis, dan galeri.</p>
        </div>

        @elseif($totalResults === 0)
        {{-- ── Tidak ada hasil ── --}}
        <div class="search-noresult">
            <i class="ti ti-mood-empty search-noresult__icon" aria-hidden="true"></i>
            <p class="search-noresult__title">
                @if($q)
                    Tidak ada hasil untuk "{{ $q }}"
                @else
                    Tidak ada hasil untuk filter ini
                @endif
            </p>
            <p class="search-noresult__desc">
                @if($q)
                    Coba kata kunci yang lebih umum atau periksa ejaan.
                @else
                    Coba ubah atau hapus beberapa filter.
                @endif
            </p>
            <a href="{{ route('documents.index') }}" class="search-btn search-btn--primary">
                <i class="ti ti-file-text" aria-hidden="true"></i>
                Lihat semua dokumen
            </a>
        </div>

        @else
        {{-- ── Ada hasil ── --}}
        <div class="search-summary">
            <p>Ditemukan <strong>{{ number_format($totalResults) }} hasil</strong>
                @if($q)
                    untuk "<em>{{ $q }}</em>"
                @elseif($hasFilters)
                    berdasarkan filter aktif
                @endif
            </p>
        </div>

        {{-- ══ DOKUMEN HUKUM ══ --}}
        @if($documents->count())
        <section class="search-section" aria-labelledby="sec-dokumen">
            <div class="search-section__head">
                <h2 id="sec-dokumen" class="search-section__title">
                    <span class="search-section__accent search-section__accent--green"></span>
                    Dokumen Hukum
                    <span class="search-section__count">{{ $documents->count() }} hasil</span>
                </h2>
                <a href="{{ route('documents.index', ['q' => $q]) }}" class="search-section__more">
                    Lihat semua <i class="ti ti-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="search-doc-list">
                @foreach($documents as $doc)
                <div class="search-doc-item">
                    <div class="search-doc-item__icon search-doc-item__icon--green" aria-hidden="true">
                        <i class="ti ti-file-text"></i>
                    </div>
                    <div class="search-doc-item__body">
                        <div class="search-doc-item__meta">
                            @if($doc->category)
                            <span class="search-badge" style="background-color:{{ $doc->category->color ?? '#1B5E20' }}20; color:{{ $doc->category->color ?? '#1B5E20' }};">
                                {{ $doc->category->name }}
                            </span>
                            @endif
                            @if($doc->year)
                            <span class="search-doc-item__year">{{ $doc->year }}</span>
                            @endif
                        </div>
                        <h3 class="search-doc-item__title">
                            <a href="{{ route('documents.show', $doc->slug) }}">
                                {!! \Illuminate\Support\Str::of($doc->title)->replace($q, '<mark>'.$q.'</mark>') !!}
                            </a>
                        </h3>
                        @if($doc->document_number)
                        <p class="search-doc-item__num">No. {{ $doc->document_number }}</p>
                        @endif
                        @if($doc->abstract)
                        <p class="search-doc-item__abstract">{{ $doc->abstract }}</p>
                        @endif
                    </div>
                    <div class="search-doc-item__actions">
                        <a href="{{ route('documents.show', $doc->slug) }}" class="search-btn search-btn--outline-green">
                            Detail
                        </a>
                        @if($doc->file_path)
                        <a href="{{ route('documents.download', $doc->slug) }}" class="search-btn search-btn--yellow" title="Unduh dokumen">
                            <i class="ti ti-download" aria-hidden="true"></i>
                            <span>Unduh</span>
                        </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- ══ INFOGRAFIS ══ --}}
        @if($infographics->count())
        <section class="search-section" aria-labelledby="sec-infografis">
            <div class="search-section__head">
                <h2 id="sec-infografis" class="search-section__title">
                    <span class="search-section__accent search-section__accent--amber"></span>
                    Infografis
                    <span class="search-section__count">{{ $infographics->count() }} hasil</span>
                </h2>
                <a href="{{ route('infographics.index') }}" class="search-section__more">
                    Lihat semua <i class="ti ti-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="search-grid search-grid--cards">
                @foreach($infographics as $item)
                <a href="{{ route('infographics.show', $item->slug) }}" class="search-media-card search-media-card--amber">
                    <div class="search-media-card__thumb">
                        @if($item->thumbnail ?? $item->image_path ?? null)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($item->thumbnail ?? $item->image_path) }}" alt="{{ $item->title }}" loading="lazy">
                        @else
                        <i class="ti ti-chart-bar search-media-card__placeholder-icon" aria-hidden="true"></i>
                        @endif
                    </div>
                    <div class="search-media-card__info">
                        <p class="search-media-card__title">{{ $item->title }}</p>
                        @if($item->created_at)
                        <p class="search-media-card__date">{{ $item->created_at->translatedFormat('d M Y') }}</p>
                        @endif
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif

        {{-- ══ GALERI ══ --}}
        @if($galleries->count())
        <section class="search-section" aria-labelledby="sec-galeri">
            <div class="search-section__head">
                <h2 id="sec-galeri" class="search-section__title">
                    <span class="search-section__accent search-section__accent--violet"></span>
                    Galeri
                    <span class="search-section__count">{{ $galleries->count() }} hasil</span>
                </h2>
                <a href="{{ route('gallery.index') }}" class="search-section__more">
                    Lihat semua <i class="ti ti-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="search-grid search-grid--cards">
                @foreach($galleries as $item)
                @php
                    $galleryImage = $item->cover_image ?: $item->cover_url;
                    $gallerySrc = $galleryImage
                        ? (\Illuminate\Support\Str::startsWith($galleryImage, ['http://', 'https://', '/']) ? $galleryImage : \Illuminate\Support\Facades\Storage::url($galleryImage))
                        : null;
                @endphp
                <a href="{{ route('gallery.show', $item->slug) }}" class="search-media-card search-media-card--violet">
                    <div class="search-media-card__thumb">
                        @if($gallerySrc)
                        <img src="{{ $gallerySrc }}" alt="{{ $item->title }}" loading="lazy">
                        @else
                        <i class="ti ti-photo search-media-card__placeholder-icon" aria-hidden="true"></i>
                        @endif
                    </div>
                    <div class="search-media-card__info">
                        <p class="search-media-card__title">{{ $item->title }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif

        {{-- ══ BERITA ══ --}}
        @if($news->count())
        <section class="search-section" aria-labelledby="sec-berita">
            <div class="search-section__head">
                <h2 id="sec-berita" class="search-section__title">
                    <span class="search-section__accent search-section__accent--blue"></span>
                    Berita
                    <span class="search-section__count">{{ $news->count() }} hasil</span>
                </h2>
                <a href="{{ route('news.index') }}" class="search-section__more">
                    Lihat semua <i class="ti ti-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="search-news-list">
                @foreach($news as $item)
                <a href="{{ route('news.show', $item->slug) }}" class="search-news-item">
                    <div class="search-news-item__thumb">
                        @if($item->thumbnail ?? null)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($item->thumbnail) }}" alt="{{ $item->title }}" loading="lazy">
                        @else
                        <i class="ti ti-news search-news-item__placeholder" aria-hidden="true"></i>
                        @endif
                    </div>
                    <div class="search-news-item__body">
                        <p class="search-news-item__title">{{ $item->title }}</p>
                        @if($item->created_at)
                        <time class="search-news-item__date" datetime="{{ $item->created_at->toDateString() }}">
                            {{ $item->created_at->translatedFormat('d M Y') }}
                        </time>
                        @endif
                    </div>
                    <i class="ti ti-chevron-right search-news-item__arrow" aria-hidden="true"></i>
                </a>
                @endforeach
            </div>
        </section>
        @endif

        @endif {{-- end totalResults --}}
    </div>
</div>

@endsection

@push('styles')
<style>
/* ══════════════════════════════════════════
   HERO
══════════════════════════════════════════ */
.search-hero {
    background: linear-gradient(135deg, #0f2d5e 0%, #1a4a8f 60%, #1e5aa0 100%);
    padding: 3rem 0 2rem;
}
.search-hero__inner {
    max-width: 56rem;
    margin: 0 auto;
    padding: 0 1rem;
}
.search-breadcrumb {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.75rem;
    color: rgba(255,255,255,0.6);
    margin-bottom: 1.25rem;
}
.search-breadcrumb a {
    color: rgba(255,255,255,0.75);
    text-decoration: none;
}
.search-breadcrumb a:hover { color: #fff; }
.search-hero__title {
    margin-bottom: 1.75rem;
}
.search-hero__title h1 {
    font-size: clamp(1.5rem, 5vw, 2.25rem);
    font-weight: 700;
    color: #fff;
    margin: 0 0 0.5rem;
    line-height: 1.25;
}
.search-hero__keyword { color: #7dd3fc; }
.search-hero__title p {
    color: rgba(255,255,255,0.65);
    font-size: 0.9rem;
    margin: 0;
    max-width: 38rem;
}

/* ── Search Card ── */
.search-card {
    background: #fff;
    border-radius: 1.25rem;
    padding: 1.25rem;
    box-shadow: 0 8px 32px rgba(0,0,0,0.18);
}
.search-card__input-wrap {
    position: relative;
    margin-bottom: 1rem;
}
.search-card__input-icon {
    position: absolute;
    left: 0.9rem;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.1rem;
    color: #60a5fa;
    pointer-events: none;
}
.search-card__input {
    width: 100%;
    box-sizing: border-box;
    border: 1.5px solid #e2e8f0;
    border-radius: 0.75rem;
    background: #f8fafc;
    padding: 0.8rem 2.5rem 0.8rem 2.5rem;
    font-size: 0.95rem;
    color: #0f172a;
    outline: none;
    transition: border-color .15s, box-shadow .15s;
}
.search-card__input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59,130,246,.12);
    background: #fff;
}
.search-card__input::placeholder { color: #94a3b8; }
.search-card__clear {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    text-decoration: none;
    display: flex;
    align-items: center;
    padding: 0.2rem;
    border-radius: 50%;
}
.search-card__clear:hover { color: #475569; background: #f1f5f9; }

/* Filters */
.search-card__filters { display: flex; flex-direction: column; gap: 0.85rem; }
.search-card__filter-label {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #64748b;
    font-weight: 600;
    margin-bottom: 0.4rem;
}
.search-card__chips { display: flex; flex-wrap: wrap; gap: 0.4rem; }
.search-chip {
    display: inline-flex;
    align-items: center;
    padding: 0.35rem 0.8rem;
    border-radius: 9999px;
    font-size: 0.8rem;
    border: 1.5px solid #e2e8f0;
    color: #475569;
    background: #f8fafc;
    cursor: pointer;
    transition: all .15s;
    user-select: none;
}
.search-chip:hover { border-color: #93c5fd; background: #eff6ff; color: #1d4ed8; }
.search-chip--active { background: #1d4ed8; color: #fff; border-color: #1d4ed8; }
.search-card__selects {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 0.5rem;
    align-items: end;
}
@media (max-width: 480px) {
    .search-card__selects {
        grid-template-columns: 1fr 1fr;
    }
    .search-card__submit { grid-column: 1 / -1; }
}
.search-card__select-wrap { display: flex; flex-direction: column; }
.search-card__select {
    border: 1.5px solid #e2e8f0;
    border-radius: 0.6rem;
    padding: 0.65rem 0.75rem;
    font-size: 0.85rem;
    color: #0f172a;
    background: #f8fafc;
    outline: none;
    transition: border-color .15s;
}
.search-card__select:focus { border-color: #3b82f6; background: #fff; }
.search-card__submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    background: #1d4ed8;
    color: #fff;
    border: none;
    border-radius: 0.6rem;
    padding: 0.65rem 1.25rem;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition: background .15s;
    white-space: nowrap;
}
.search-card__submit:hover { background: #1e40af; }

/* Active filter tags */
.search-card__active-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem;
    padding-top: 0.25rem;
    border-top: 1px solid #f1f5f9;
}
.search-active-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.72rem;
    padding: 0.25rem 0.6rem;
    border-radius: 9999px;
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
}
.search-active-tag--source { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }
.search-active-tag--reset {
    background: #fef2f2;
    color: #dc2626;
    border-color: #fecaca;
    text-decoration: none;
    cursor: pointer;
}
.search-active-tag--reset:hover { background: #fee2e2; }

/* Suggestions */
.jdih-suggestions {
    margin-top: 0.5rem;
    border-radius: 1rem;
    border: 1px solid #e2e8f0;
    background: #fff;
    box-shadow: 0 8px 24px rgba(0,0,0,.1);
    overflow: hidden;
}

/* ══════════════════════════════════════════
   BODY
══════════════════════════════════════════ */
.search-body { padding: 2rem 0 3rem; }
.search-body__inner {
    max-width: 56rem;
    margin: 0 auto;
    padding: 0 1rem;
}

/* ── Summary ── */
.search-summary {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 0.75rem;
    padding: 0.75rem 1rem;
    margin-bottom: 1.75rem;
    font-size: 0.875rem;
    color: #64748b;
}
.search-summary strong { color: #0f172a; font-weight: 600; }

/* ── Section ── */
.search-section { margin-bottom: 2.5rem; }
.search-section__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.875rem;
}
.search-section__title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.95rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}
.search-section__accent {
    display: inline-block;
    width: 3px;
    height: 1.1em;
    border-radius: 2px;
    flex-shrink: 0;
}
.search-section__accent--green  { background: #15803d; }
.search-section__accent--amber  { background: #d97706; }
.search-section__accent--violet { background: #7c3aed; }
.search-section__accent--blue   { background: #2563eb; }
.search-section__count {
    font-size: 0.75rem;
    font-weight: 400;
    color: #94a3b8;
}
.search-section__more {
    font-size: 0.8rem;
    color: #2563eb;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.2rem;
    white-space: nowrap;
}
.search-section__more:hover { text-decoration: underline; }

/* ══ DOKUMEN LIST ══ */
.search-doc-list { display: flex; flex-direction: column; gap: 0.625rem; }
.search-doc-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 0.875rem;
    padding: 0.875rem 1rem;
    transition: border-color .15s, box-shadow .15s;
}
.search-doc-item:hover {
    border-color: #fde68a;
    box-shadow: 0 2px 8px rgba(0,0,0,.06);
}
.search-doc-item__icon {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1rem;
    margin-top: 0.1rem;
}
.search-doc-item__icon--green { background: #f0fdf4; color: #15803d; }
.search-doc-item__body { flex: 1; min-width: 0; }
.search-doc-item__meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.375rem;
    margin-bottom: 0.3rem;
}
.search-badge {
    display: inline-block;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 0.15rem 0.5rem;
    border-radius: 9999px;
}
.search-doc-item__year { font-size: 0.72rem; color: #94a3b8; }
.search-doc-item__title {
    font-size: 0.875rem;
    font-weight: 600;
    color: #0f172a;
    margin: 0 0 0.2rem;
    line-height: 1.4;
}
.search-doc-item__title a { color: inherit; text-decoration: none; }
.search-doc-item__title a:hover { color: #15803d; }
.search-doc-item__title mark {
    background: #fef08a;
    color: #713f12;
    border-radius: 2px;
    padding: 0 1px;
}
.search-doc-item__num { font-size: 0.75rem; color: #94a3b8; margin: 0; }
.search-doc-item__abstract {
    font-size: 0.8rem;
    color: #64748b;
    margin: 0.35rem 0 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.search-doc-item__actions {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 0.75rem;
    flex-shrink: 0;
    margin-top: 0.1rem;
}
.search-doc-item__actions .search-btn {
    flex: none;
}
@media (max-width: 480px) {
    .search-doc-item { flex-wrap: wrap; }
    .search-doc-item__actions { flex-direction: row; width: 100%; }
    .search-doc-item__actions .search-btn { flex: 1; justify-content: center; }
    .sr-mobile { display: inline !important; }
}

/* ══ GRID CARDS (infografis & galeri) ══ */
.search-grid--cards {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 0.75rem;
}
@media (max-width: 360px) {
    .search-grid--cards { grid-template-columns: 1fr 1fr; }
}
.search-media-card {
    display: flex;
    flex-direction: column;
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 0.875rem;
    overflow: hidden;
    text-decoration: none;
    transition: border-color .15s, transform .15s;
}
.search-media-card:hover { transform: translateY(-2px); }
.search-media-card--amber:hover { border-color: #fcd34d; }
.search-media-card--violet:hover { border-color: #c4b5fd; }
.search-media-card__thumb {
    aspect-ratio: 16/9;
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.search-media-card--amber .search-media-card__thumb { background: #fffbeb; }
.search-media-card--violet .search-media-card__thumb { background: #f5f3ff; }
.search-media-card__thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .3s;
}
.search-media-card:hover .search-media-card__thumb img { transform: scale(1.05); }
.search-media-card__placeholder-icon {
    font-size: 1.75rem;
    color: #d1d5db;
}
.search-media-card__info { padding: 0.6rem 0.75rem; }
.search-media-card__title {
    font-size: 0.8rem;
    font-weight: 600;
    color: #0f172a;
    margin: 0 0 0.2rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
}
.search-media-card--amber:hover .search-media-card__title { color: #92400e; }
.search-media-card--violet:hover .search-media-card__title { color: #5b21b6; }
.search-media-card__date { font-size: 0.7rem; color: #94a3b8; margin: 0; }

/* ══ BERITA LIST ══ */
.search-news-list { display: flex; flex-direction: column; gap: 0.5rem; }
.search-news-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 0.875rem;
    padding: 0.75rem 0.875rem;
    text-decoration: none;
    transition: border-color .15s, box-shadow .15s;
}
.search-news-item:hover {
    border-color: #93c5fd;
    box-shadow: 0 2px 8px rgba(0,0,0,.05);
}
.search-news-item__thumb {
    width: 4.5rem;
    height: 3.25rem;
    border-radius: 0.5rem;
    overflow: hidden;
    flex-shrink: 0;
    background: #eff6ff;
    display: flex;
    align-items: center;
    justify-content: center;
}
.search-news-item__thumb img { width: 100%; height: 100%; object-fit: cover; }
.search-news-item__placeholder { font-size: 1.25rem; color: #bfdbfe; }
.search-news-item__body { flex: 1; min-width: 0; }
.search-news-item__title {
    font-size: 0.875rem;
    font-weight: 600;
    color: #0f172a;
    margin: 0 0 0.2rem;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.search-news-item:hover .search-news-item__title { color: #1d4ed8; }
.search-news-item__date { font-size: 0.72rem; color: #94a3b8; }
.search-news-item__arrow { font-size: 1rem; color: #cbd5e1; flex-shrink: 0; }

/* ══ EMPTY / NO RESULT ══ */
.search-empty, .search-noresult {
    text-align: center;
    padding: 4rem 1rem;
}
.search-empty__icon, .search-noresult__icon {
    font-size: 3rem;
    color: #cbd5e1;
    display: block;
    margin: 0 auto 1rem;
}
.search-empty__title, .search-noresult__title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 0.5rem;
}
.search-empty__desc, .search-noresult__desc {
    font-size: 0.875rem;
    color: #94a3b8;
    margin: 0 0 1.5rem;
    max-width: 30rem;
    margin-left: auto;
    margin-right: auto;
}

/* ══ BUTTONS ══ */
.search-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.3rem;
    font-size: 0.78rem;
    font-weight: 600;
    padding: 0.45rem 0.85rem;
    border-radius: 0.5rem;
    text-decoration: none;
    transition: all .15s;
    white-space: nowrap;
    cursor: pointer;
}
.search-btn--primary {
    background: #0f172a;
    color: #fff;
    border: none;
    padding: 0.7rem 1.5rem;
    border-radius: 9999px;
    font-size: 0.875rem;
}
.search-btn--primary:hover { background: #1e293b; }
.search-btn--outline-green {
    border: 1.5px solid #bbf7d0;
    color: #15803d;
    background: transparent;
}
.search-btn--outline-green:hover { background: #f0fdf4; }
.search-btn--yellow {
    background: #15803d;
    color: #fff;
    border: none;
    padding: 0.7rem 1.5rem;
    border-radius: 9999px;
}
.search-btn--yellow:hover { background: #166534; }
.search-btn--icon {
    padding: 0.55rem;
    width: 2.6rem;
    min-width: 2.6rem;
    height: 2.6rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.search-btn--icon i {
    font-size: 1rem;
}

/* ══ UTILITIES ══ */
.sr-only {
    position: absolute;
    width: 1px; height: 1px;
    padding: 0; margin: -1px;
    overflow: hidden;
    clip: rect(0,0,0,0);
    white-space: nowrap;
    border: 0;
}
.sr-mobile { display: none; }

/* ══ SUGGESTION STYLES ══ */
.jdih-suggest-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #f1f5f9;
    text-decoration: none;
    transition: background .1s;
}
.jdih-suggest-item:hover { background: #f8fafc; }
.jdih-suggest-thumb {
    width: 2.5rem;
    height: 2.5rem;
    flex-shrink: 0;
    border-radius: 0.5rem;
    overflow: hidden;
    background: #eff6ff;
    display: flex;
    align-items: center;
    justify-content: center;
}
.jdih-suggest-thumb img { width: 100%; height: 100%; object-fit: cover; }
.jdih-suggest-thumb-icon { background: rgba(59,130,246,.1); }
.jdih-suggest-text { flex: 1; min-width: 0; display: flex; flex-direction: column; }
.jdih-suggest-title { font-size: 0.875rem; color: #0f172a; line-height: 1.4; }
.jdih-suggest-sub { font-size: 0.72rem; color: #64748b; margin-top: 0.2rem; }
.jdih-suggest-badge {
    flex-shrink: 0;
    margin-left: auto;
    padding: 0.2rem 0.5rem;
    border-radius: 9999px;
    font-size: 0.7rem;
    background: rgba(59,130,246,.1);
    color: #2563eb;
}
.jdih-suggest-group-label {
    padding: 0.6rem 1rem 0.25rem;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #94a3b8;
    font-weight: 600;
}
.jdih-suggest-all {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1rem;
    font-size: 0.875rem;
    color: #0f172a;
    border-top: 1px solid #f1f5f9;
    text-decoration: none;
}
.jdih-suggest-all:hover { background: #f8fafc; }
.jdih-suggest-empty, .jdih-suggest-loading {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem;
    font-size: 0.875rem;
    color: #94a3b8;
}
.jdih-suggest-spinner {
    width: 14px;
    height: 14px;
    border: 2px solid #e2e8f0;
    border-top-color: #3b82f6;
    border-radius: 50%;
    animation: spin .6s linear infinite;
    display: inline-block;
}
@keyframes spin { to { transform: rotate(360deg); } }
</style>
@endpush

@push('scripts')
<script>
(function () {
    const input = document.getElementById('resultSearchInput');
    const dropdown = document.getElementById('resultSuggestions');
    const suggestUrl = '{{ route("search.suggest") }}';
    if (!input || !dropdown) return;

    let debounceTimer = null;

    function typeLabel(type) {
        return {
            dokumen: 'Dokumen',
            infografis: 'Infografis',
            berita: 'Berita',
            galeri: 'Galeri',
            kategori: 'Kategori',
            tahun: 'Tahun',
            nomor: 'Nomor',
        }[type] || type;
    }

    function escHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function highlight(text, query) {
        if (!query) return escHtml(text);
        const escaped = query.replace(/[.*+?^${}()|[\\]\\]/g, '\\$&');
        return escHtml(text).replace(new RegExp('(' + escaped + ')', 'gi'), '<mark style="background:#fef08a;color:#713f12;border-radius:2px;padding:0 1px">$1</mark>');
    }

    function getIcon(type) {
        const icons = {
            dokumen: 'ti-file-text',
            infografis: 'ti-chart-bar',
            berita: 'ti-news',
            galeri: 'ti-photo',
            kategori: 'ti-tag',
            tahun: 'ti-calendar',
        };
        return '<i class="ti ' + (icons[type] || 'ti-file') + '" style="font-size:1rem"></i>';
    }

    function render(data) {
        const suggestions = data.suggestions || [];
        const query = data.query || '';
        const searchAllUrl = data.search_all_url || '';

        if (!suggestions.length) {
            dropdown.innerHTML = '<div class="jdih-suggest-empty"><i class="ti ti-search" style="font-size:1rem"></i> Tidak ada hasil untuk "<strong>' + escHtml(query) + '</strong>"</div>';
            show();
            return;
        }

        const groups = {};
        suggestions.forEach(function (item) {
            groups[item.type] = groups[item.type] || [];
            groups[item.type].push(item);
        });

        let html = '';
        Object.keys(groups).forEach(function (type) {
            html += '<div class="jdih-suggest-group-label">' + typeLabel(type) + '</div>';
            groups[type].forEach(function (item) {
                const thumb = item.image
                    ? '<span class="jdih-suggest-thumb"><img src="' + escHtml(item.image) + '" alt="' + escHtml(item.label) + '"></span>'
                    : '<span class="jdih-suggest-thumb jdih-suggest-thumb-icon" style="color:' + (item.color || '#2563eb') + '">' + getIcon(type) + '</span>';
                html += '<a href="' + escHtml(item.url) + '" class="jdih-suggest-item">'
                    + thumb
                    + '<span class="jdih-suggest-text">'
                    + '<span class="jdih-suggest-title">' + highlight(item.label, query) + '</span>'
                    + (item.sub ? '<span class="jdih-suggest-sub">' + escHtml(item.sub) + '</span>' : '')
                    + '</span>'
                    + '<span class="jdih-suggest-badge" style="background:' + (item.color || '#2563eb') + '22;color:' + (item.color || '#2563eb') + '">' + typeLabel(type) + '</span>'
                    + '</a>';
            });
        });

        html += '<a href="' + escHtml(searchAllUrl) + '" class="jdih-suggest-all"><i class="ti ti-search" style="font-size:.9rem"></i> Lihat semua hasil untuk "<strong>' + escHtml(query) + '</strong>"</a>';
        dropdown.innerHTML = html;
        show();
    }

    function show() { dropdown.hidden = false; }
    function hide() { dropdown.hidden = true; }

    input.addEventListener('input', function () {
        const q = input.value.trim();
        clearTimeout(debounceTimer);
        if (q.length < 2) { hide(); return; }

        dropdown.innerHTML = '<div class="jdih-suggest-loading"><span class="jdih-suggest-spinner"></span> Mencari...</div>';
        show();

        debounceTimer = setTimeout(function () {
            fetch(suggestUrl + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(render)
                .catch(hide);
        }, 350);
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('#resultSearchWrapper')) hide();
    });

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') hide();
    });

    dropdown.addEventListener('click', function (e) {
        if (e.target.closest('.jdih-suggest-item')) setTimeout(hide, 0);
    });

    document.querySelectorAll('.search-chip').forEach(function (label) {
        var cb = label.querySelector('input[type="checkbox"]');
        if (!cb) return;
        label.addEventListener('click', function () {
            setTimeout(function () {
                label.classList.toggle('search-chip--active', cb.checked);
            }, 0);
        });
    });
})();
</script>
@endpush
