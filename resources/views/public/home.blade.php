@extends('layouts.public')

@section('title', 'Beranda - JDIH DPRD Kabupaten Tanah Datar')

@push('styles')
<style>
    :root {
        --navy:      #0f2d5c;
        --navy-mid:  #163672;
        --navy-light:#1e4494;
        --gold:      #c9a227;
        --gold-light:#e8b83a;
        --sky:       #e8f0fb;
        --sky-mid:   #d0e0f7;
        --white:     #ffffff;
        --text:      #1a2a42;
        --muted:     #556080;
        --border:    #d4dff0;
        --bg:        #f4f7fc;
    }

    * { box-sizing: border-box; }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--text);
        background: var(--bg);
    }

    /* ── HERO ── */
    .hero {
        background: linear-gradient(135deg, var(--navy) 0%, var(--navy-mid) 55%, #1a4fa8 100%);
        position: relative;
        overflow: visible;
        padding: 5rem 0 4rem;
    }
    .hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(ellipse 70% 60% at 80% 20%, rgba(201,162,39,.12) 0%, transparent 60%),
            radial-gradient(ellipse 50% 50% at 10% 80%, rgba(255,255,255,.05) 0%, transparent 60%);
    }
    .hero-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
        background-size: 60px 60px;
    }
    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        background: rgba(201,162,39,.15);
        border: 1px solid rgba(201,162,39,.35);
        border-radius: 100px;
        padding: .3rem .9rem;
        font-size: .72rem;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--gold-light);
    }
    .hero-label::before {
        content: '';
        width: 6px; height: 6px;
        background: var(--gold-light);
        border-radius: 50%;
    }
    .hero h1 {
        font-family: 'Lora', serif;
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 600;
        line-height: 1.25;
        color: #fff;
        margin: 1rem 0;
    }
    .hero p {
        color: rgba(255,255,255,.75);
        font-size: 1rem;
        line-height: 1.7;
        max-width: 30rem;
    }
    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        background: var(--gold);
        color: var(--navy);
        font-weight: 700;
        font-size: .85rem;
        padding: .75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        transition: background .2s, transform .15s;
        border: none;
        cursor: pointer;
    }
    .btn-primary:hover { background: var(--gold-light); transform: translateY(-1px); }
    .btn-outline {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        background: transparent;
        color: #fff;
        font-weight: 600;
        font-size: .85rem;
        padding: .75rem 1.5rem;
        border-radius: 8px;
        border: 1px solid rgba(255,255,255,.3);
        text-decoration: none;
        transition: border-color .2s, background .2s;
    }
    .btn-outline:hover { border-color: rgba(255,255,255,.7); background: rgba(255,255,255,.07); }

    /* Hero info card */
    .hero-card {
        background: rgba(255,255,255,.07);
        border: 1px solid rgba(255,255,255,.12);
        backdrop-filter: blur(12px);
        border-radius: 16px;
        padding: 2rem;
    }
    .hero-stat {
        background: rgba(15,45,92,.5);
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 10px;
        padding: 1rem 1.2rem;
        flex: 1;
    }
    .hero-stat-num {
        font-family: 'Lora', serif;
        font-size: 2rem;
        font-weight: 600;
        color: var(--gold-light);
        line-height: 1;
    }
    .hero-stat-label { font-size: .72rem; color: rgba(255,255,255,.55); margin-top: .3rem; text-transform: uppercase; letter-spacing: .08em; }

    /* ── SEARCH SECTION ── */
    .search-section {
        background: var(--white);
        border-bottom: 1px solid var(--border);
        padding: 2.5rem 0;
    }
    .search-box {
        background: var(--bg);
        border: 1.5px solid var(--border);
        border-radius: 12px;
        padding: 1.75rem 2rem;
    }
    .search-input-wrap {
        position: relative;
    }
    .search-input-wrap svg {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--muted);
        pointer-events: none;
    }
    .search-input {
        width: 100%;
        padding: .85rem 1rem .85rem 2.75rem;
        border: 1.5px solid var(--border);
        border-radius: 8px;
        font-family: inherit;
        font-size: .9rem;
        color: var(--text);
        background: #fff;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }
    .search-input:focus {
        border-color: var(--navy-light);
        box-shadow: 0 0 0 3px rgba(30,68,148,.12);
    }
    .search-input::placeholder { color: var(--muted); }

    .search-select {
        padding: .85rem 1rem;
        border: 1.5px solid var(--border);
        border-radius: 8px;
        font-family: inherit;
        font-size: .875rem;
        color: var(--text);
        background: #fff;
        outline: none;
        width: 100%;
        transition: border-color .2s;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23556080' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right .85rem center;
        padding-right: 2.5rem;
    }
    .search-select:focus { border-color: var(--navy-light); }

    .filter-chip {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .4rem .85rem;
        border: 1.5px solid var(--border);
        border-radius: 100px;
        font-size: .8rem;
        font-weight: 500;
        color: var(--text);
        background: #fff;
        cursor: pointer;
        transition: border-color .2s, background .2s;
        user-select: none;
        white-space: nowrap;
    }
    .filter-chip input { display: none; }
    .filter-chip.active,
    .filter-chip:has(input:checked) {
        border-color: var(--navy-light);
        background: var(--sky);
        color: var(--navy);
    }
    .filter-chip .dot {
        width: 7px; height: 7px;
        border-radius: 50%;
        background: var(--border);
        flex-shrink: 0;
    }
    .filter-chip:has(input:checked) .dot { background: var(--navy-light); }

    /* ── CONTENT SECTION ── */
    .content-section {
        padding: 3.5rem 0;
        background: var(--bg);
    }

    .section-eyebrow {
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--navy-light);
        display: flex;
        align-items: center;
        gap: .5rem;
    }
    .section-eyebrow::before {
        content: '';
        display: inline-block;
        width: 18px; height: 2px;
        background: var(--gold);
        border-radius: 2px;
    }
    .section-title {
        font-family: 'Lora', serif;
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--navy);
        margin: .4rem 0 0;
    }

    /* Cards */
    .card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        transition: box-shadow .2s, border-color .2s, transform .2s;
    }
    .card:hover {
        box-shadow: 0 4px 20px rgba(15,45,92,.1);
        border-color: var(--sky-mid);
        transform: translateY(-2px);
    }
    .card-body { padding: 1.25rem 1.5rem; }
    .card-link { text-decoration: none; display: block; }

    .card-tag {
        display: inline-block;
        font-size: .7rem;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        padding: .25rem .65rem;
        border-radius: 100px;
        background: var(--sky);
        color: var(--navy-light);
        margin-bottom: .6rem;
    }
    .card-title {
        font-size: .9rem;
        font-weight: 600;
        color: var(--navy);
        line-height: 1.45;
        margin: 0 0 .4rem;
    }
    .card-meta {
        font-size: .75rem;
        color: var(--muted);
        display: flex;
        align-items: center;
        gap: .4rem;
    }
    .card-meta svg { flex-shrink: 0; }

    .badge {
        display: inline-block;
        font-size: .68rem;
        font-weight: 600;
        padding: .2rem .6rem;
        border-radius: 100px;
        background: var(--sky);
        color: var(--navy-light);
        border: 1px solid var(--sky-mid);
        white-space: nowrap;
    }

    /* Stat cards */
    .stat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 1.5rem;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }
    .stat-icon {
        width: 44px; height: 44px;
        border-radius: 10px;
        background: var(--sky);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: var(--navy-light);
    }
    .stat-num {
        font-family: 'Lora', serif;
        font-size: 1.75rem;
        font-weight: 600;
        color: var(--navy);
        line-height: 1;
    }
    .stat-label { font-size: .8rem; color: var(--muted); margin-top: .25rem; }

    /* Quick links */
    .quick-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: .9rem 1.1rem;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 9px;
        text-decoration: none;
        font-size: .875rem;
        font-weight: 600;
        color: var(--navy);
        transition: border-color .2s, background .2s, transform .15s;
    }
    .quick-link:hover {
        border-color: var(--navy-light);
        background: var(--sky);
        transform: translateX(3px);
    }
    .quick-link-icon {
        width: 32px; height: 32px;
        border-radius: 7px;
        background: var(--sky);
        display: flex; align-items: center; justify-content: center;
        color: var(--navy-light);
        flex-shrink: 0;
    }
    .quick-link:hover .quick-link-icon { background: var(--navy-light); color: #fff; }
    .quick-link-arrow { color: var(--muted); font-size: .85rem; transition: color .2s; }
    .quick-link:hover .quick-link-arrow { color: var(--navy); }

    /* ── FEATURES ── */
    .features-section {
        background: var(--navy);
        padding: 4rem 0;
    }
    .feature-card {
        background: rgba(255,255,255,.06);
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 12px;
        padding: 1.75rem;
        transition: background .2s, border-color .2s;
    }
    .feature-card:hover { background: rgba(255,255,255,.1); border-color: rgba(201,162,39,.3); }
    .feature-icon {
        width: 44px; height: 44px;
        border-radius: 10px;
        background: rgba(201,162,39,.15);
        border: 1px solid rgba(201,162,39,.25);
        display: flex; align-items: center; justify-content: center;
        color: var(--gold-light);
        margin-bottom: 1rem;
    }
    .feature-title { font-size: 1rem; font-weight: 600; color: #fff; margin: 0 0 .5rem; }
    .feature-desc { font-size: .85rem; color: rgba(255,255,255,.6); line-height: 1.6; margin: 0; }

    /* ── BOTTOM SECTION ── */
    .bottom-section { background: var(--white); padding: 4rem 0; border-top: 1px solid var(--border); }

    /* Map card */
    .map-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
    }
    .map-card-body { padding: 1.25rem 1.5rem; }

    /* ── GRID UTILITIES ── */
    .container { max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; }
    @media (min-width: 640px)  { .container { padding: 0 2rem; } }
    @media (min-width: 1024px) { .container { padding: 0 2.5rem; } }

    .grid-2 { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
    .grid-3 { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
    .grid-4 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }
    @media (min-width: 768px) {
        .grid-2 { grid-template-columns: repeat(2, 1fr); }
        .grid-3 { grid-template-columns: repeat(3, 1fr); }
    }
    @media (min-width: 1024px) {
        .hero-layout { display: grid; grid-template-columns: 1.1fr .9fr; gap: 3rem; align-items: center; }
        .search-layout { display: grid; grid-template-columns: 1.4fr .9fr; gap: 1.5rem; align-items: start; }
        .grid-4 { grid-template-columns: repeat(4, 1fr); }
    }

    .flex { display: flex; }
    .flex-wrap { flex-wrap: wrap; }
    .items-center { align-items: center; }
    .gap-3 { gap: .75rem; }
    .gap-4 { gap: 1rem; }
    .mt-2 { margin-top: .5rem; }
    .mt-3 { margin-top: .75rem; }
    .mt-4 { margin-top: 1rem; }
    .mt-6 { margin-top: 1.5rem; }
    .mt-8 { margin-top: 2rem; }
    .mb-6 { margin-bottom: 1.5rem; }
    .space-y-3 > * + * { margin-top: .75rem; }
    .space-y-4 > * + * { margin-top: 1rem; }
    .relative { position: relative; }

    /* Divider */
    .divider { height: 1px; background: var(--border); margin: 2rem 0; }

    /* Search suggestion dropdown */
    .jdih-suggestions {
        position: absolute;
        left: 0; right: 0;
        top: calc(100% + 6px);
        z-index: 40;
        background: #fff;
        border: 1.5px solid var(--border);
        border-radius: 10px;
        box-shadow: 0 8px 30px rgba(15,45,92,.12);
        overflow: hidden;
        min-width: 100%;
        max-height: min(420px, calc(100vh - 180px));
        overflow-y: auto;
        box-sizing: border-box;
    }
    .jdih-suggestions.hidden { display: none; }
    .suggest-group-label {
        padding: .5rem 1rem .3rem;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--muted);
        border-bottom: 1px solid var(--border);
        background: var(--bg);
    }
    .suggest-item {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: .7rem 1rem;
        font-size: .875rem;
        color: var(--text);
        text-decoration: none;
        transition: background .15s;
    }
    .suggest-item:hover { background: var(--sky); }
    .suggest-icon {
        width: 32px; height: 32px;
        border-radius: 7px;
        background: var(--sky);
        display: flex; align-items: center; justify-content: center;
        color: var(--navy-light);
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')

{{-- ═══════════════════ HERO ═══════════════════ --}}
<section class="hero">
    <div class="hero-grid"></div>
    <div class="container" style="position:relative">
        <div class="hero-layout">

            {{-- Left --}}
            <div>
                <span class="hero-label">Portal Resmi JDIH DPRD</span>
                <h1>Akses Dokumen Hukum Daerah &amp; Informasi Publik</h1>
                <p>Temukan peraturan daerah, yurisprudensi, artikel, dan informasi legislatif secara cepat dari satu portal resmi DPRD Kabupaten Tanah Datar.</p>
                <div class="flex flex-wrap gap-3 mt-6">
                    <a href="{{ url('/documents') }}" class="btn-primary">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Cari Dokumen
                    </a>
                    <a href="{{ url('/about') }}" class="btn-outline">
                        Pelajari Lebih Lanjut
                    </a>
                </div>

                <div class="flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('documents.peraturan') }}" class="btn-outline">Peraturan</a>
                    <a href="{{ route('documents.monografi') }}" class="btn-outline">Monografi</a>
                    <a href="{{ route('documents.artikel') }}" class="btn-outline">Artikel</a>
                    <a href="{{ route('documents.yurisprudensi') }}" class="btn-outline">Yurisprudensi</a>
                    <a href="{{ route('infographics.index') }}" class="btn-outline">Infografis</a>
                    <a href="{{ route('gallery.index') }}" class="btn-outline">Galeri</a>
                </div>

                {{-- Stat chips --}}
                <div class="flex flex-wrap gap-3 mt-8">
                    <div class="hero-stat">
                        <div class="hero-stat-num">{{ number_format($stats['documents']) }}</div>
                        <div class="hero-stat-label">Dokumen Tersedia</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-num">{{ number_format($stats['categories']) }}</div>
                        <div class="hero-stat-label">Kategori Aktif</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-num">{{ number_format($upcomingAgendas->count()) }}</div>
                        <div class="hero-stat-label">Agenda Publik</div>
                    </div>
                </div>
            </div>

            {{-- Right card --}}
            <div class="hero-card" style="margin-top:2rem">
                <p style="font-size:.72rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--gold-light);">Portal Hukum Terpadu</p>
                <h2 style="font-family:'Lora',serif;font-size:1.4rem;font-weight:600;color:#fff;margin:.6rem 0 .75rem;line-height:1.35">Semua konten hukum DPRD dalam satu tempat.</h2>
                <p style="font-size:.875rem;color:rgba(255,255,255,.65);line-height:1.7">Akses dokumen resmi, berita legislatif, infografis, dan agenda DPRD Kabupaten Tanah Datar dengan mudah.</p>

                <div class="divider" style="border:none;height:1px;background:rgba(255,255,255,.1);margin:1.25rem 0;"></div>

                <div class="space-y-3">
                    @foreach([
                        ['icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'title'=>'Dokumen Resmi', 'desc'=>'Peraturan daerah &amp; produk legislatif terverifikasi'],
                        ['icon'=>'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z', 'title'=>'Berita &amp; Pengumuman', 'desc'=>'Update kegiatan dan informasi legislatif terkini'],
                        ['icon'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'title'=>'Agenda Publik', 'desc'=>'Jadwal rapat, sidang, dan acara DPRD'],
                    ] as $item)
                    <div style="display:flex;align-items:center;gap:.75rem;padding:.7rem;background:rgba(15,45,92,.35);border:1px solid rgba(255,255,255,.08);border-radius:9px;">
                        <div style="width:34px;height:34px;border-radius:7px;background:rgba(201,162,39,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <svg width="16" height="16" fill="none" stroke="var(--gold-light)" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/></svg>
                        </div>
                        <div>
                            <div style="font-size:.85rem;font-weight:600;color:#fff;">{!! $item['title'] !!}</div>
                            <div style="font-size:.75rem;color:rgba(255,255,255,.5);margin-top:.1rem;">{!! $item['desc'] !!}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>



{{-- ═══════════════════ SEARCH ═══════════════════ --}}
<section class="search-section">
    <div class="container">
        <div class="search-layout">

            {{-- Search box --}}
            <div class="search-box">
                <div class="section-eyebrow">Pencarian Portal</div>
                <h2 class="section-title">Cari Dokumen, Berita &amp; Agenda</h2>

                <form action="{{ route('search.index') }}" method="GET" style="margin-top:1.25rem">
                    {{-- Main search row --}}
                    <div style="display:flex;gap:.75rem;margin-bottom:.75rem;flex-wrap:wrap;">
                        <div class="search-input-wrap" style="flex:1;min-width:200px">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
                            <input id="homeSearchInput" type="text" name="q"
                                placeholder="Cari peraturan, berita, infografis..."
                                class="search-input" autocomplete="off">
                            <div id="homeSearchSuggestions" class="jdih-suggestions hidden"></div>
                        </div>
                        <button type="submit" class="btn-primary" style="white-space:nowrap">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
                            Cari Sekarang
                        </button>
                    </div>

                    {{-- Filters row --}}
                    <div style="display:flex;gap:.75rem;flex-wrap:wrap;margin-bottom:.75rem;">
                        <select name="category" class="search-select" style="flex:1;min-width:150px;max-width:220px">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->slug }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <select name="year" class="search-select" style="flex:1;min-width:120px;max-width:160px">
                            <option value="">Semua Tahun</option>
                            @for($year = now()->year; $year >= 1945; $year--)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endfor
                        </select>
                    </div>

                    {{-- Source chips --}}
                    <div class="flex flex-wrap gap-3">
                        @php $searchSources = ['documents'=>'Dokumen','news'=>'Berita','infographics'=>'Infografis','gallery'=>'Galeri']; @endphp
                        @foreach($searchSources as $key => $label)
                        <label class="filter-chip">
                            <input type="checkbox" name="source[]" value="{{ $key }}" checked>
                            <span class="dot"></span>
                            {{ $label }}
                        </label>
                        @endforeach
                    </div>
                </form>
            </div>

            {{-- Quick links sidebar --}}
            <div>
                <div class="section-eyebrow">Akses Cepat</div>
                <div class="space-y-3 mt-3">
                    <a href="{{ route('news.index') }}" class="quick-link">
                        <div style="display:flex;align-items:center;gap:.65rem;">
                            <div class="quick-link-icon">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            </div>
                            Berita Terbaru
                        </div>
                        <span class="quick-link-arrow">→</span>
                    </a>
                    <a href="{{ route('documents.index') }}" class="quick-link">
                        <div style="display:flex;align-items:center;gap:.65rem;">
                            <div class="quick-link-icon">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            Semua Dokumen
                        </div>
                        <span class="quick-link-arrow">→</span>
                    </a>
                    <a href="{{ route('agenda.index') }}" class="quick-link">
                        <div style="display:flex;align-items:center;gap:.65rem;">
                            <div class="quick-link-icon">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            Agenda Publik
                        </div>
                        <span class="quick-link-arrow">→</span>
                    </a>
                    <a href="{{ route('guest-book.index') }}" class="quick-link">
                        <div style="display:flex;align-items:center;gap:.65rem;">
                            <div class="quick-link-icon">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            Buku Tamu DPRD
                        </div>
                        <span class="quick-link-arrow">→</span>
                    </a>
                </div>

                {{-- Mini stats --}}
                <div class="stat-card mt-4" style="flex-direction:column;gap:.75rem;padding:1.25rem">
                    <p class="section-eyebrow">Statistik Portal</p>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-top:.25rem">
                        <div>
                            <div class="stat-num" style="font-size:1.5rem">{{ number_format($stats['documents']) }}</div>
                            <div class="stat-label">Dokumen</div>
                        </div>
                        <div>
                            <div class="stat-num" style="font-size:1.5rem">{{ number_format($stats['categories']) }}</div>
                            <div class="stat-label">Kategori</div>
                        </div>
                        <div>
                            <div class="stat-num" style="font-size:1.5rem">{{ number_format($latestNews->count()) }}</div>
                            <div class="stat-label">Berita</div>
                        </div>
                        <div>
                            <div class="stat-num" style="font-size:1.5rem">{{ number_format($upcomingAgendas->count()) }}</div>
                            <div class="stat-label">Agenda</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══════════════════ CONTENT CARDS ═══════════════════ --}}
<section class="content-section">
    <div class="container">
        <div class="grid-3">

            {{-- Berita Terbaru --}}
            <div>
                <div class="section-eyebrow">Berita Terbaru</div>
                <h3 class="section-title">Update Legislatif</h3>
                <div class="space-y-3 mt-4">
                    @forelse($latestNews as $newsItem)
                    <a href="{{ route('news.show', $newsItem->slug) }}" class="card card-link">
                        <div class="card-body">
                            <div class="card-tag">Berita</div>
                            <p class="card-title">{{ Str::limit($newsItem->title, 72) }}</p>
                            <div class="card-meta">
                                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $newsItem->published_at?->format('d M Y') ?? $newsItem->created_at->format('d M Y') }}
                            </div>
                        </div>
                    </a>
                    @empty
                    <div class="card"><div class="card-body"><p style="font-size:.85rem;color:var(--muted)">Belum ada berita terbaru.</p></div></div>
                    @endforelse
                </div>
            </div>

            {{-- Dokumen Terbaru --}}
            <div>
                <div class="section-eyebrow">Dokumen Terbaru</div>
                <h3 class="section-title">Produk Legislatif</h3>
                <div class="space-y-3 mt-4">
                    @forelse($latestDocuments as $document)
                    <a href="{{ route('documents.show', $document->slug) }}" class="card card-link">
                        <div class="card-body">
                            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:.5rem;margin-bottom:.4rem">
                                @if($document->category)
                                    <span class="card-tag" style="margin-bottom:0">{{ $document->category->name }}</span>
                                @else
                                    <span class="card-tag" style="margin-bottom:0">Dokumen</span>
                                @endif
                                @if($document->year)
                                    <span class="badge">{{ $document->year }}</span>
                                @endif
                            </div>
                            <p class="card-title mt-2">{{ Str::limit($document->title, 72) }}</p>
                            <div class="card-meta">
                                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Dokumen Hukum
                            </div>
                        </div>
                    </a>
                    @empty
                    <div class="card"><div class="card-body"><p style="font-size:.85rem;color:var(--muted)">Belum ada dokumen terbaru.</p></div></div>
                    @endforelse
                </div>
            </div>

            {{-- Agenda Mendatang --}}
            <div>
                <div class="section-eyebrow">Agenda Mendatang</div>
                <h3 class="section-title">Jadwal Publik</h3>
                @php
                    $agendaItems = $upcomingAgendas->count() ? $upcomingAgendas : $todayAgendas;
                @endphp
                <div class="space-y-3 mt-4">
                    @forelse($agendaItems as $agenda)
                    @if($agenda->slug)
                        <a href="{{ route('agenda.show', $agenda->slug) }}" class="card card-link">
                    @else
                        <div class="card">
                    @endif
                        <div class="card-body">
                            <div class="card-tag">Agenda</div>
                            <p class="card-title">{{ Str::limit($agenda->title, 72) }}</p>
                            <div class="card-meta">
                                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $agenda->start_datetime?->format('d M Y, H:i') ?? 'Tanggal belum ditentukan' }}
                            </div>
                        </div>
                    @if($agenda->slug)
                        </a>
                    @else
                        </div>
                    @endif
                    @empty
                    <div class="card"><div class="card-body"><p style="font-size:.85rem;color:var(--muted)">Belum ada agenda mendatang.</p></div></div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══════════════════ FEATURES ═══════════════════ --}}
<section class="features-section">
    <div class="container">
        <div style="text-align:center;margin-bottom:2.5rem">
            <p style="font-size:.72rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--gold-light);">Fitur Utama</p>
            <h2 style="font-family:'Lora',serif;font-size:clamp(1.5rem,3vw,2rem);font-weight:600;color:#fff;margin:.5rem 0 .75rem;">Mudah, Terpercaya, dan Transparan</h2>
            <p style="font-size:.9rem;color:rgba(255,255,255,.6);max-width:36rem;margin:0 auto;line-height:1.7">JDIH DPRD Kabupaten Tanah Datar hadir untuk memudahkan masyarakat mengakses informasi hukum daerah secara resmi dan terbuka.</p>
        </div>

        <div class="grid-3">
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="feature-title">Dokumen Terverifikasi</h3>
                <p class="feature-desc">Akses peraturan daerah, peraturan DPRD, dan produk legislatif dengan sumber resmi yang terverifikasi.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
                </div>
                <h3 class="feature-title">Pencarian Cepat &amp; Akurat</h3>
                <p class="feature-desc">Temukan informasi berdasarkan topik, jenis dokumen, dan tahun dengan antarmuka yang mudah digunakan.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="feature-title">Responsif Semua Perangkat</h3>
                <p class="feature-desc">Desain mobile-friendly yang dapat diakses dengan nyaman dari handphone, tablet, maupun komputer.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════ BOTTOM: MAP + MENU ═══════════════════ --}}
<section class="bottom-section">
    <div class="container">
        <div class="grid-3">

            {{-- Menu Cepat --}}
            <div>
                <div class="section-eyebrow">Akses Layanan</div>
                <h3 class="section-title">Menu Layanan</h3>
                <div class="space-y-3 mt-4">
                    @foreach([
                        ['icon'=>'M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z','label'=>'Pencarian Dokumen','desc'=>'Peraturan, artikel, dan yurisprudensi'],
                        ['icon'=>'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z','label'=>'Berita Terbaru','desc'=>'Update legislatif dan kegiatan DPRD'],
                        ['icon'=>'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z','label'=>'Galeri Publik','desc'=>'Foto dan dokumentasi acara DPRD'],
                    ] as $item)
                    <div style="display:flex;align-items:center;gap:.85rem;padding:1rem 1.1rem;background:#fff;border:1px solid var(--border);border-radius:10px;">
                        <div style="width:36px;height:36px;border-radius:8px;background:var(--sky);display:flex;align-items:center;justify-content:center;color:var(--navy-light);flex-shrink:0;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/></svg>
                        </div>
                        <div>
                            <div style="font-size:.875rem;font-weight:600;color:var(--navy)">{{ $item['label'] }}</div>
                            <div style="font-size:.75rem;color:var(--muted);margin-top:.1rem">{{ $item['desc'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div style="margin-top:1.5rem;padding:1.25rem;background:var(--sky);border:1px solid var(--sky-mid);border-radius:10px;">
                    <p style="font-size:.8rem;font-weight:600;color:var(--navy);margin-bottom:.4rem">Butuh bantuan?</p>
                    <p style="font-size:.8rem;color:var(--muted);line-height:1.6;margin-bottom:.85rem">Isi buku tamu digital jika Anda ingin berkonsultasi atau meminta bantuan.</p>
                    <a href="{{ route('guest-book.index') }}" class="btn-primary" style="width:100%;justify-content:center;">Isi Buku Tamu</a>
                </div>
            </div>

            {{-- Informasi Penting --}}
            <div>
                <div class="section-eyebrow">Informasi &amp; Pengumuman</div>
                <h3 class="section-title">Info Terkini</h3>
                <div class="space-y-3 mt-4">
                    <div style="padding:1.1rem 1.25rem;background:#fff;border:1px solid var(--border);border-left:3px solid var(--gold);border-radius:10px;">
                        <p style="font-size:.875rem;font-weight:600;color:var(--navy)">Publikasi Infografis</p>
                        <p style="font-size:.8rem;color:var(--muted);margin-top:.3rem;line-height:1.5">Ringkasan peraturan daerah dalam bentuk visual yang mudah dipahami.</p>
                    </div>
                    <div style="padding:1.1rem 1.25rem;background:#fff;border:1px solid var(--border);border-left:3px solid #10b981;border-radius:10px;">
                        <p style="font-size:.875rem;font-weight:600;color:var(--navy)">Transparansi Publik</p>
                        <p style="font-size:.8rem;color:var(--muted);margin-top:.3rem;line-height:1.5">Seluruh dokumen dan informasi dapat diakses secara gratis oleh masyarakat.</p>
                    </div>
                </div>
            </div>

            {{-- Map --}}
            <div>
                <div class="section-eyebrow">Lokasi Kantor</div>
                <h3 class="section-title">DPRD Tanah Datar</h3>
                <div class="map-card mt-4">
                    <div style="overflow:hidden;border-radius:10px 10px 0 0;">
                        <iframe style="width:100%;height:220px;border:0;display:block"
                            src="https://maps.google.com/maps?q=-0.4763713,100.6235386&hl=id&z=16&output=embed"
                            allowfullscreen loading="lazy"></iframe>
                    </div>
                    <div class="map-card-body">
                        <p style="font-size:.875rem;font-weight:600;color:var(--navy)">Kantor DPRD Kab. Tanah Datar</p>
                        <p style="font-size:.8rem;color:var(--muted);margin-top:.3rem;line-height:1.5">Jl. Jenderal Sudirman, Batusangkar, Kabupaten Tanah Datar, Sumatera Barat.</p>
                        <a href="https://www.google.com/maps/place/Kantor+DPRD+Kabupaten+Tanah+Datar/@-0.4763713,100.6235386,556m"
                            target="_blank" rel="noopener noreferrer"
                            style="display:inline-flex;align-items:center;gap:.4rem;margin-top:.75rem;font-size:.8rem;font-weight:600;color:var(--navy-light);text-decoration:none;">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Buka di Google Maps ↗
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('homeSearchInput');
    const dropdown = document.getElementById('homeSearchSuggestions');
    const suggestUrl = '{{ route("search.suggest") }}';
    const searchUrl = '{{ route("search.index") }}';
    if (!input || !dropdown) {
        return;
    }

    let debounceTimer = null;

    const typeLabel = t => ({ dokumen:'Dokumen', infografis:'Infografis', berita:'Berita', galeri:'Galeri', kategori:'Kategori', tahun:'Tahun', nomor:'Nomor' }[t] || t);
    
    function escapeHtml(text) {
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }
    const icons = {
        dokumen:   `<svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>`,
        infografis:`<svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>`,
        berita:    `<svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>`,
        galeri:    `<svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>`
    };

    function highlight(text, q) {
        const escaped = q.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        return text.replace(new RegExp(`(${escaped})`, 'gi'), '<mark style="background:#fde68a;color:#1a2a42;border-radius:3px;padding:0 2px">$1</mark>');
    }

    function render(results) {
        if (!results || !results.length) {
            dropdown.innerHTML = `<div class="suggest-group-label" style="padding:.7rem 1rem;font-size:.8rem;text-transform:none;letter-spacing:0;color:var(--muted)">Tidak ada hasil untuk "<span style=\"font-weight:600\">${escapeHtml(input.value)}</span>"</div>`;
            dropdown.classList.remove('hidden');
            return;
        }
        const groups = {};
        results.forEach(item => { if (!groups[item.type]) groups[item.type] = []; groups[item.type].push(item); });
        let html = '';
        Object.entries(groups).forEach(([type, items]) => {
            html += `<div class="suggest-group-label">${typeLabel(type)}</div>`;
            items.forEach(item => {
                html += `<a href="${item.url}" class="suggest-item">
                    <span class="suggest-icon">${icons[item.type] || icons.dokumen}</span>
                    <div>
                        <div style="font-weight:500;color:var(--navy);line-height:1.3">${highlight(item.label, input.value)}</div>
                        ${item.sub ? `<div style="font-size:.72rem;color:var(--muted);margin-top:.15rem">${item.sub}</div>` : ''}
                    </div>
                </a>`;
            });
        });
        html += `<a href="${searchUrl}?q=${encodeURIComponent(input.value)}" style="display:block;padding:.65rem 1rem;font-size:.8rem;font-weight:600;color:var(--navy-light);border-top:1px solid var(--border);background:var(--bg);text-decoration:none;">Lihat semua hasil untuk "<span style=\"font-weight:600\">${escapeHtml(input.value)}</span>" →</a>`;
        dropdown.innerHTML = html;
        dropdown.classList.remove('hidden');
    }

    function hide() { dropdown.classList.add('hidden'); }

    input.addEventListener('input', () => {
        const q = input.value.trim();
        clearTimeout(debounceTimer);
        if (q.length < 2) { hide(); return; }
        dropdown.innerHTML = `<div style="padding:.75rem 1rem;font-size:.8rem;color:var(--muted)">Mencari...</div>`;
        dropdown.classList.remove('hidden');
        debounceTimer = setTimeout(async () => {
            try {
                const response = await fetch(`${suggestUrl}?q=${encodeURIComponent(q)}`, { headers: { 'Accept': 'application/json' } });
                if (!response.ok) {
                    const body = await response.text();
                    console.error('Suggestion fetch failed', response.status, body);
                    throw new Error(`HTTP ${response.status}`);
                }
                const data = await response.json();
                render(Array.isArray(data.suggestions) ? data.suggestions : []);
            } catch (error) {
                console.error('Suggestion error:', error);
                dropdown.innerHTML = `<div style="padding:.75rem 1rem;font-size:.8rem;color:#ef4444">Gagal memuat saran</div>`;
            }
        }, 350);
    });

    document.addEventListener('click', e => {
        if (!e.target.closest('#homeSearchInput') && !e.target.closest('#homeSearchSuggestions')) hide();
    });
    window.addEventListener('scroll', hide, { passive: true });
    window.addEventListener('resize', hide);
    input.addEventListener('keydown', e => { if (e.key === 'Escape') hide(); });

    /* Filter chip active state */
    document.querySelectorAll('.filter-chip').forEach(chip => {
        chip.addEventListener('change', () => {
            chip.classList.toggle('active', chip.querySelector('input')?.checked);
        });
        if (chip.querySelector('input')?.checked) chip.classList.add('active');
    });
});
</script>
@endpush

@endsection
